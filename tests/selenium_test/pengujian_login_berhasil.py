from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

options = Options()
options.add_experimental_option('excludeSwitches', ['enable-logging'])
driver = webdriver.Chrome(options=options)

try:
    # Membuka halaman login Laravel
    driver.get("https://dkp2bsatpolpp.papuaselatan.go.id/login")
    print("[Membuka halaman login]")
    
    time.sleep(2)
    
    print("[Mengisi form login dengan username dan password yang benar]")

    # Isi form login
    username_field = driver.find_element(By.NAME, "username")
    password_field = driver.find_element(By.NAME, "password")

    username_field.send_keys("admin")
    password_field.send_keys("Admin123*")

    time.sleep(2)

    # klik tombol login
    login_button = driver.find_element(
        By.XPATH, "/html/body/div/div[3]/form/div[3]/button")
    login_button.click()
    print("[Klik tombol login]")

    time.sleep(2)
    current_url = driver.current_url

    # melakukan pengeceakan apakah login berhasil
    current_url = driver.current_url
    if "dashboardAdmin" in current_url or "home" in current_url.lower():
        print("[Login berhasil, sistem menerima password]")
    else:
        print("[Login gagal, sistem menolak password]")

    time.sleep(2)

    print("[Testing login berhasil]")
    
    time.sleep(2)
    
    print("[Selesai melakukan pengujian login berhasil]")
except Exception as e:
    print("[Terjadi kesalahan:", e, "]")
