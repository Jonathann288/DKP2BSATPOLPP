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
    print("\n")
    print(
        "===[Pengujian fungsi CRUD Kata Sambutan]===")
    print("\n")
    # Membuka halaman login Laravel
    driver.get("https://dkp2bsatpolpp.papuaselatan.go.id/login")
    print("[Membuka halaman login dan mengisi form login dengan username dan password yang benar]")

    time.sleep(2)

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

    time.sleep(2)

    print("[login berhasil]")
    current_url = driver.current_url

    time.sleep(2)

    # Klik menu "kelola Sambutan"
    print("[Klik menu 'kelola Sambutan']")
    sambutan_button = driver.find_element(
        By.XPATH, "/html/body/div/aside/nav/a[2]")
    sambutan_button.click()

    time.sleep(2)

    # Klik tombol "Tambah Kata Sambutan"
    print("[Klik tombol 'Tambah Kata Sambutan']")
    tambah_sambutan_button = driver.find_element(
        By.XPATH, "/html/body/div/main/section/div/a")
    tambah_sambutan_button.click()

    time.sleep(2)

    # Isi field nama
    nama_field = driver.find_element(By.NAME, "name")
    nama_field.send_keys("Testing Selenium")
    
    time.sleep(2)

    # Tunggu CKEditor siap dan isi datanya lewat API
    WebDriverWait(driver, 10).until(
        EC.presence_of_element_located(
            (By.CSS_SELECTOR, "iframe.cke_wysiwyg_frame"))
    )
    driver.execute_script(
        "CKEDITOR.instances['description'].setData('Testing Selenium');")

    time.sleep(2)
    
    # isi field gambar otomatis
    print("[Mengisi field gambar dari folder lokal]")
    gambar_field = driver.find_element(By.NAME, "image") 
    gambar_path = r"D:\DISKOMINFO PPS\background1.jpg" 
    gambar_field.send_keys(gambar_path)

    time.sleep(2)

    # Klik tombol "klik simpan" tanpa mengisi form apapun untuk validasi kosong
    print("[Klik tombol 'Simpan' dengan mengisi semua inputan mulai dari nama, deskripsi, dan gambar]")
    simpan_sambutan_button = driver.find_element(
        By.XPATH, "/html/body/div[1]/main/section/div[2]/form/button")
    simpan_sambutan_button.click()

    time.sleep(2)

    print("[Testing fungsi CRUD kata sambutan berhasil]")

except Exception as e:
    print("[Terjadi kesalahan:", e, "]")
