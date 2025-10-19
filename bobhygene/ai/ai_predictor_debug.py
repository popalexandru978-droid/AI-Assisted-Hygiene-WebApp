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

# DOAR userii de test
usernames = ['test1', 'test1.1', 'test2', 'test3', 'test4']
cursor.execute(f"""
    SELECT id, username, household_type, men, women, children, teens 
    FROM users 
    WHERE username IN ({','.join(['%s']*len(usernames))})
""", usernames)
users = cursor.fetchall()

# Produse
cursor.execute("SELECT id, title FROM products")
products = cursor.fetchall()
df_products = pd.DataFrame(products)

# Reguli din CSV
rules = pd.read_csv("typology_rules.csv")

# Log pentru CSV
debug_log = []

for user in users:
    uid = user['id']
    uname = user['username']
    typology = user['household_type'] or '1_adult'

    total_pers = sum([
        user.get('men') or 0,
        user.get('women') or 0,
        user.get('children') or 0,
        user.get('teens') or 0
    ])

    rule_set = rules[rules['household_type'] == typology] if typology != 'personalizat' else rules[rules['household_type'] == '1_adult']

    for _, rule in rule_set.iterrows():
        keyword = rule['product_keyword'].lower()
        estimated_days = int(rule['estimated_days'])

        matches = df_products[df_products['title'].str.lower().str.contains(keyword)]
        for _, prod in matches.iterrows():
            pid = prod['id']
            title = prod['title']

            cursor.execute("""
                SELECT MAX(o.created_at) AS last_order
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = %s AND oi.product_id = %s
            """, (uid, pid))
            row = cursor.fetchone()
            if not row['last_order']:
                continue

            reminder_date = row['last_order'] + timedelta(days=int(estimated_days * 0.8))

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
                debug_log.append({
                    'username': uname,
                    'product': title,
                    'last_order': row['last_order'].date(),
                    'reminder_date': reminder_date.date(),
                    'estimated_days': estimated_days,
                    'applied_days': int(estimated_days * 0.8)
                })
                print(f"[AI] Reminder pentru {uname} – {title} pe {reminder_date.date()}")

# Export CSV
df = pd.DataFrame(debug_log)
df.to_csv("reminders_output_debug.csv", index=False)

conn.commit()
cursor.close()
conn.close()

print(f"[✅] Debug complet – reminders salvate: {len(debug_log)}")
