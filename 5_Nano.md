# Instrukcja Laboratoryjna: Nano Server i Konteneryzacja (Docker)

## Wprowadzenie
Współczesny Nano Server został maksymalnie odchudzony i nie obsługuje już tradycyjnych ról jak klasyczny IIS. Działa wyłącznie jako ultralekki obraz dla kontenerów aplikacji (np. .NET Core, Python).

W tej instrukcji przygotujesz środowisko hosta do obsługi kontenerów oraz wdrożysz ultralekki obraz Nano Server serwujący nowoczesną aplikację WWW.

---

### Zadanie 1: Instalacja silnika Docker na serwerze hosta
1. Zaloguj się na swój serwer (Desktop Experience lub Server Core) jako **Administrator** i uruchom powłokę PowerShell.
2. Pobierz oficjalny skrypt instalacyjny Docker CE:
   ```powershell
   Invoke-WebRequest -UseBasicParsing "https://raw.githubusercontent.com/microsoft/Windows-Containers/Main/helpful_tools/Install-DockerCE/install-docker-ce.ps1" -OutFile install-docker-ce.ps1
   ```
3. Uruchom pobrany skrypt:
   ```powershell
   .\install-docker-ce.ps1
   ```
4. Zrestartuj serwer:
   ```powershell
   Restart-Computer
   ```

---

### Zadanie 2: Pobranie obrazu Nano Server i weryfikacja rozmiaru
1. Po restarcie otwórz powłokę PowerShell i sprawdź, czy Docker działa prawidłowo:
   ```powershell
   docker version
   ```
2. Pobierz testowy obraz aplikacji internetowej bazujący na Nano Server 2022:
   ```powershell
   docker pull mcr.microsoft.com/dotnet/samples:aspnetapp-nanoserver-ltsc2022
   ```
3. Sprawdź listę pobranych obrazów i zanotuj w sprawozdaniu jego rozmiar (kolumna `SIZE`). Porównaj go z rozmiarem pełnego systemu Windows Server.
   ```powershell
   docker images
   ```

---

### Zadanie 3: Uruchomienie aplikacji w kontenerze
1. Uruchom kontener w tle, mapując port `8080` hosta na port `80` wewnątrz kontenera:
   ```powershell
   docker run -d -p 8080:80 --name moj_nano_serwer mcr.microsoft.com/dotnet/samples:aspnetapp-nanoserver-ltsc2022
   ```
2. Sprawdź, czy kontener został pomyślnie uruchomiony i działa w tle:
   ```powershell
   docker ps
   ```

---

### Zadanie 4: Weryfikacja i eksploracja "od środka"
1. Otwórz przeglądarkę internetową i wejdź pod adres: `http://localhost:8080` (lub użyj adresu IP serwera hosta z innego komputera). Zrób zrzut ekranu działającej aplikacji jako dowód realizacji.
2. Wejdź do wnętrza działającego kontenera, aby zobaczyć jego ograniczoną powłokę CMD:
   ```powershell
   docker exec -it moj_nano_serwer cmd
   ```
3. Będąc w kontenerze, wykonaj podstawowe polecenia diagnostyczne:
   ```cmd
   dir
   ipconfig
   ```
4. **Ciekawostka dydaktyczna:** Spróbuj uruchomić powłokę PowerShell wpisując polecenie:
   ```cmd
   powershell
   ```
   *Zauważysz, że próba zakończy się błędem. W przeciwieństwie do Server Core, nowoczesny Nano Server jest zminiaturyzowany do tego stopnia, że całkowicie usunięto z niego klasyczny PowerShell. Doskonale obrazuje to koncepcję i zalety tworzenia ultralekkich kontenerów skupionych wyłącznie na uruchamianiu aplikacji.*
5. Wyjdź z powłoki kontenera wpisując:
   ```cmd
   exit
   ```

---

### Sprawozdanie
Do sprawozdania należy dołączyć wszystkie wymagane zrzuty ekranu, odpowiedzieć na pytania postawione przez prowadzącego oraz krótko podsumować, czym różni się zarządzanie w klasycznym systemie Server Core od wdrażania usług na kontenerach w oparciu o Nano Server.
