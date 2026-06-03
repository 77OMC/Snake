# Instrukcja Laboratoryjna: Nowoczesne Środowiska Windows Server 2022/2025 i Nano Server

## 1. Cel laboratorium
Poznanie i praktyczne zastosowanie dwóch głównych paradygmatów wdrażania nowoczesnych usług w systemach z rodziny Windows Server: zarządzania wierszem poleceń (PowerShell) oraz konteneryzacji aplikacji (Docker) w oparciu o zminiaturyzowany system operacyjny Nano Server.

## 2. Wymagania wstępne
*   Uruchomiona maszyna wirtualna z systemem Windows Server 2022 lub 2025.
*   Uprawnienia konta **Administrator**.
*   Dostęp do sieci Internet na maszynie wirtualnej w celu pobrania skryptów instalacyjnych i obrazów kontenerów.

## 3. Podział laboratorium
Laboratorium zostało podzielone na dwie niezależne ścieżki (warianty). Możesz wykonać jedną z nich (zgodnie ze swoimi zainteresowaniami) lub obie:
*   **Wariant A (Dla Administratorów i Sieciowców):** Skupia się na konfiguracji "surowego" systemu Server Core wyłącznie za pomocą wiersza poleceń (PowerShell) oraz przygotowaniu go do pracy w sieci.
*   **Wariant B (Dla Programistów i DevOps):** Skupia się na przygotowaniu środowiska hosta do obsługi kontenerów oraz wdrożeniu ultralekkiego obrazu Nano Server serwującego nowoczesną aplikację WWW.

## 4. Sprawozdanie
Do sprawozdania z zajęć laboratoryjnych należy dołączyć:
*   Wszystkie wymagane zrzuty ekranu, które potwierdzają poprawność konfiguracji.
*   Odpowiedzi na pytania postawione przez prowadzącego (m.in. porównanie rozmiaru obrazu).
*   Krótkie podsumowanie opisujące główne różnice w modelu zarządzania między Wariantem A a Wariantem B.

---

## 5. Przebieg pracy

### 🖥️ Wariant A: Administracja Server Core za pomocą PowerShell

W tej ścieżce pracujesz na maszynie wirtualnej z zainstalowanym systemem Windows Server (wersja Server Core, bez środowiska graficznego).

**Zadanie 1: Wstępna konfiguracja i zmiana tożsamości serwera**
Domyślna nazwa serwera po instalacji jest generowana losowo. Twoim pierwszym zadaniem jest nadanie mu czytelnej nazwy.
1. Zaloguj się do systemu jako Administrator.
2. Uruchom powłokę PowerShell (wpisz `powershell` i naciśnij Enter).
3. Sprawdź obecną nazwę komputera:
   ```powershell
   hostname
   ```
4. Zmień nazwę serwera na `CORE-WWW-01` (lub inną wskazaną przez prowadzącego):
   ```powershell
   Rename-Computer -NewName "CORE-WWW-01"
   ```
5. Uruchom serwer ponownie:
   ```powershell
   Restart-Computer
   ```

**Zadanie 2: Konfiguracja interfejsu sieciowego**
Aby serwer mógł świadczyć usługi, musi posiadać stały adres IP.
1. Wyświetl listę dostępnych kart sieciowych, aby poznać ich wskaźnik (`ifIndex`) oraz nazwę (zazwyczaj "Ethernet"):
   ```powershell
   Get-NetAdapter
   ```
2. Zdefiniuj statyczny adres IP (dostosuj adresy do swojej sieci laboratoryjnej, np. 192.168.1.100 z maską 24-bitową):
   ```powershell
   New-NetIPAddress -InterfaceAlias "Ethernet" -IPAddress 192.168.1.100 -PrefixLength 24 -DefaultGateway 192.168.1.1
   ```
3. Ustaw serwer DNS (np. 8.8.8.8):
   ```powershell
   Set-DnsClientServerAddress -InterfaceAlias "Ethernet" -ServerAddresses 8.8.8.8
   ```

**Zadanie 3: Instalacja roli Internet Information Services (IIS)**
1. Sprawdź, czy rola IIS jest dostępna/zainstalowana:
   ```powershell
   Get-WindowsFeature -Name Web-Server
   ```
2. Zainstaluj rolę wraz z narzędziami do zarządzania:
   ```powershell
   Install-WindowsFeature -Name Web-Server -IncludeManagementTools
   ```
3. Upewnij się, że usługa działa poprawnie (status "Running"):
   ```powershell
   Get-Service -Name W3SVC
   ```

**Zadanie 4: Weryfikacja i modyfikacja zawartości WWW**
1. Utwórz nową stronę główną, nadpisując domyślny plik IIS:
   ```powershell
   Set-Content -Path "C:\inetpub\wwwroot\iisstart.htm" -Value "<h1>Witaj na serwerze Core! Konfiguracja zakonczona sukcesem.</h1>"
   ```
2. Z poziomu innej maszyny w tej samej sieci otwórz przeglądarkę internetową, wpisz przypisany adres IP i wykonaj zrzut ekranu jako dowód.

**Zadanie 5 (Dla zaawansowanych): Switch Embedded Teaming (SET)**
Nowoczesne środowiska wymagają odporności na awarie. Użyjemy technologii SET, która zastąpiła stary mechanizm NIC Teaming.
1. Upewnij się, że Twoja maszyna wirtualna posiada dwie karty sieciowe (dodaj drugą w ustawieniach wirtualizatora, jeśli to konieczne).
2. Sprawdź ich nazwy (`Get-NetAdapter`).
3. Utwórz nowy wirtualny przełącznik (vSwitch) z włączoną technologią SET, grupujący obie karty:
   ```powershell
   New-VMSwitch -Name "ZespolSET" -NetAdapterName "Ethernet", "Ethernet 2" -EnableEmbeddedTeaming $true
   ```
4. Wyświetl konfigurację i zrób zrzut ekranu:
   ```powershell
   Get-VMSwitchTeam -Name "ZespolSET"
   ```

---

### 🐳 Wariant B: Nano Server i Konteneryzacja (Docker)

Współczesny Nano Server został maksymalnie odchudzony i nie obsługuje już tradycyjnych ról jak klasyczny IIS. Działa wyłącznie jako obraz dla kontenerów aplikacji (np. .NET Core, Python).

**Zadanie 1: Instalacja silnika Docker na serwerze hosta**
1. Zaloguj się na swój serwer (Desktop Experience lub Server Core) jako Administrator i uruchom PowerShell.
2. Pobierz oficjalny skrypt instalacyjny Docker CE:
   ```powershell
   Invoke-WebRequest -UseBasicParsing "https://raw.githubusercontent.com/microsoft/Windows-Containers/Main/helpful_tools/Install-DockerCE/install-docker-ce.ps1" -OutFile install-docker-ce.ps1
   ```
3. Uruchom skrypt:
   ```powershell
   .\install-docker-ce.ps1
   ```
4. Zrestartuj serwer:
   ```powershell
   Restart-Computer
   ```

**Zadanie 2: Pobranie obrazu Nano Server i weryfikacja rozmiaru**
1. Po restarcie otwórz PowerShell i sprawdź, czy Docker działa:
   ```powershell
   docker version
   ```
2. Pobierz testowy obraz aplikacji internetowej bazujący na Nano Server 2022:
   ```powershell
   docker pull mcr.microsoft.com/dotnet/samples:aspnetapp-nanoserver-ltsc2022
   ```
3. Sprawdź listę obrazów i zanotuj w sprawozdaniu rozmiar (kolumna `SIZE`). Porównaj go z rozmiarem pełnego systemu Windows Server:
   ```powershell
   docker images
   ```

**Zadanie 3: Uruchomienie aplikacji w kontenerze**
1. Uruchom kontener w tle, mapując port `8080` hosta na port `80` wewnątrz kontenera:
   ```powershell
   docker run -d -p 8080:80 --name moj_nano_serwer mcr.microsoft.com/dotnet/samples:aspnetapp-nanoserver-ltsc2022
   ```
2. Sprawdź, czy kontener działa:
   ```powershell
   docker ps
   ```

**Zadanie 4: Weryfikacja i eksploracja "od środka"**
1. Otwórz przeglądarkę internetową i wejdź pod adres: `http://localhost:8080` (lub użyj adresu IP hosta z innego komputera). Zrób zrzut ekranu działającej aplikacji.
2. Wejdź do wnętrza działającego kontenera, aby zobaczyć jego ograniczoną powłokę:
   ```powershell
   docker exec -it moj_nano_serwer cmd
   ```
3. Będąc w kontenerze, wykonaj polecenia diagnostyczne:
   ```cmd
   dir
   ipconfig
   ```
4. **Zadanie badawcze:** Spróbuj uruchomić powłokę PowerShell, wpisując polecenie:
   ```cmd
   powershell
   ```
   *Wniosek: Polecenie powinno zakończyć się błędem. Obraz Nano Server, w przeciwieństwie do Server Core, jest celowo pozbawiony powłoki PowerShell w celu drastycznej redukcji objętości (lekkości) całego obrazu.*
5. Wyjdź z kontenera wpisując:
   ```cmd
   exit
   ```