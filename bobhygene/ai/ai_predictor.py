import pandas as pd
import mysql.connector
from datetime import datetime, timedelta

# Conectare DB
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="produse_igiena1"
)
cursor = conn.cursor(dictionary=True)

# ✅ Selectăm TOȚI userii cu AI activ
cursor.execute("""
    SELECT id, username, household_type, men, women, children, teens 
    FROM users 
    WHERE ai_assist = 1
""")
users = cursor.fetchall()

# Produse
cursor.execute("SELECT id, title FROM products")
products = cursor.fetchall()
df_products = pd.DataFrame(products)

# Reguli din CSV
rules = pd.read_csv("typology_rules.csv")

# Reminder generator
new_reminders = []

for user in users:
    uid = user['id']
    typology = user['household_type'] or '1_adult'
    total_pers = sum([
        user.get('men') or 0,
        user.get('women') or 0,
        user.get('children') or 0,
        user.get('teens') or 0
    ])

    # Selectăm regula în funcție de tipologie
    if typology != 'personalizat':
        rule_set = rules[rules['household_type'] == typology]
    else:
        rule_set = rules[rules['household_type'] == '1_adult']  # fallback

    for _, rule in rule_set.iterrows():
        keyword = rule['product_keyword'].lower()
        estimated_days = int(rule['estimated_days'])

        # Căutăm produse care se potrivesc cu keyword-ul
        matches = df_products[df_products['title'].str.lower().str.contains(keyword)]
        for _, prod in matches.iterrows():
            pid = prod['id']

            # Căutăm ultima dată când userul a comandat acel produs
            cursor.execute("""
                SELECT MAX(o.created_at) AS last_order
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = %s AND oi.product_id = %s
            """, (uid, pid))
            row = cursor.fetchone()
            if not row['last_order']:
                continue

            # Calculăm data reminderului pe baza comportamentului
            reminder_date = row['last_order'] + timedelta(days=int(estimated_days * 0.8))

            # Verificăm dacă reminder-ul există deja
            cursor.execute("""
                SELECT id FROM reminders 
                WHERE user_id = %s AND product_id = %s
            """, (uid, pid))
            exists = cursor.fetchone()

            if not exists:
                cursor.execute("""
                    INSERT INTO reminders (user_id, product_id, reminder_date, status)
                    VALUES (%s, %s, %s, 'pending')
                """, (uid, pid, reminder_date.date()))
                new_reminders.append((uid, pid, reminder_date.date()))

conn.commit()
cursor.close()
conn.close()

print(f"[✅] Reminder-e generate: {len(new_reminders)}")
