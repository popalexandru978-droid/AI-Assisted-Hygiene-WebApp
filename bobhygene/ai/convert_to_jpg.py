import os
from PIL import Image

# Calea absolută către folderul cu imagini
folder = "C:/xampp/htdocs/bobhygene/images/produse"

for filename in os.listdir(folder):
    file_path = os.path.join(folder, filename)
    name, ext = os.path.splitext(filename)

    if ext.lower() in ['.jpeg', '.png', '.jpg']:
        try:
            img = Image.open(file_path).convert("RGB")
            new_filename = name + ".jpg"
            new_path = os.path.join(folder, new_filename)
            img.save(new_path, "JPEG", quality=95)

            if ext.lower() != '.jpg':
                os.remove(file_path)

            print(f"✔️ Convertit: {filename} -> {new_filename}")
        except Exception as e:
            print(f"❌ Eroare la {filename}: {e}")
