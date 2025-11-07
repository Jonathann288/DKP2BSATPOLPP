from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

options = Options()
driver = webdriver.Chrome(options=options)

try:
    #Buka halaman login Laravel
    driver.get("http://127.0.0.1:8000/login")
    print("[Membuka halaman login...]")

    #Tunggu sampai elemen login siap
    WebDriverWait(driver, 10).until(
        EC.presence_of_element_located((By.NAME, "username"))
    )

    #Isi form login
    username_field = driver.find_element(By.NAME, "username")
    password_field = driver.find_element(By.NAME, "password")

    username_field.send_keys("admin1")
    password_field.send_keys("Admin123*")

    #Klik tombol login
    login_button = driver.find_element(By.XPATH, "/html/body/div/div[3]/form/div[3]/button")
    login_button.click()
    print("[Klik tombol login...]")

    #Tunggu halaman pindah ke dashboard
    time.sleep(3)

    #Klik menu "Profil"
    profil_button = driver.find_element(By.XPATH, "/html/body/div/aside/nav/a[4]")
    profil_button.click()
    time.sleep(2)

    #Klik tombol "Tambah Profil"
    tambah_profil_button = driver.find_element(By.XPATH, "/html/body/div/main/section/div/a")
    tambah_profil_button.click()
    time.sleep(2)

    #Tunggu CKEditor muncul dan isi konten
    print("[Mengisi CKEditor...]")

    iframe = WebDriverWait(driver, 10).until(
        EC.presence_of_element_located((By.CSS_SELECTOR, "iframe.cke_wysiwyg_frame"))
    )

    iframe = driver.find_element(By.CSS_SELECTOR, "iframe.cke_wysiwyg_frame")
    driver.switch_to.frame(iframe)
    editable = driver.find_element(By.TAG_NAME, "body")
    driver.execute_script("arguments[0].innerHTML = 'Isi otomatis dari Selenium 🚀';", editable)
    driver.switch_to.default_content()


    #Isi form lainnya
    visi_field = driver.find_element(By.NAME, "visi")
    misi_field = driver.find_element(By.NAME, "misi")

    visi_field.send_keys("Visi selenium")
    misi_field.send_keys("Misi selenium")

    print("[Semua field berhasil diisi!]")
    
    time.sleep(5)

    #(opsional) Klik tombol Simpan
    save_button = driver.find_element(By.XPATH, "/html/body/div[1]/main/section/div[2]/form/button")
    save_button.click()
    print("[Klik tombol Simpan...]")
    
    time.sleep(5)
    
    logout_button = driver.find_element(By.XPATH, "/html/body/div/aside/form/button")
    logout_button.click()
    print("[saat nya logout... bye bye...👋]")

    #Verifikasi halaman akhir
    current_url = driver.current_url
    print("[Sekarang di:", current_url, "]")
except Exception as e:
    print("[Terjadi kesalahan:", e, "]")

finally:
    driver.quit()
