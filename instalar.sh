#!/bin/bash
# Instala e configura o Gerenciador de S.A em um Ubuntu (Apache + PHP + MariaDB).
#
# Como usar na máquina virtual:
#   sudo apt update && sudo apt install -y git
#   cd /var/www/html
#   sudo git clone https://github.com/Zulon7/S.A-Charles.git
#   cd S.A-Charles
#   sudo bash instalar.sh
#
# Pode rodar de novo sem problemas, MENOS a parte do banco (passo 6):
# o schema.sql apaga as tabelas antes de criar, então rodar de novo apaga todos os dados.
# Para não recriar o banco, rode assim:  sudo bash instalar.sh --sem-banco

# Para no primeiro erro, em vez de continuar com algo pela metade
set -e

# Roda a partir da pasta do projeto, de onde quer que o script seja chamado
cd "$(dirname "$0")"

if [ "$(id -u)" != "0" ]; then
    echo "Rode com sudo:  sudo bash instalar.sh"
    exit 1
fi

# ===== 1. Instalar os programas =====
# Logo depois de ligar a máquina, o Ubuntu roda as atualizações automáticas,
# que seguram o apt ("A aguardar por tranca de cache" / "Waiting for cache lock").
# Lock::Timeout faz o apt esperar até 30 minutos elas terminarem, em vez de dar erro.
apt -o DPkg::Lock::Timeout=1800 update
apt -o DPkg::Lock::Timeout=1800 install -y apache2 php libapache2-mod-php php-mysql php-mbstring mariadb-server

# ===== 2. Deixar o Apache salvar os arquivos enviados =====
chown www-data uploads

# ===== 3. Aumentar o limite de upload do PHP (padrão do Ubuntu é 2 MB, o site aceita 10 MB) =====
PHPV=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
sed -i 's/^upload_max_filesize = .*/upload_max_filesize = 10M/' /etc/php/$PHPV/apache2/php.ini
sed -i 's/^post_max_size = .*/post_max_size = 12M/' /etc/php/$PHPV/apache2/php.ini

# ===== 4. Ativar o .htaccess (bloqueia acesso direto à pasta uploads) =====
sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
systemctl restart apache2

# ===== 5. Criar o banco sa e o usuário sauser =====
mysql <<'SQL'
CREATE DATABASE IF NOT EXISTS sa CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER IF NOT EXISTS 'sauser'@'localhost' IDENTIFIED BY '';
CREATE USER IF NOT EXISTS 'sauser'@'127.0.0.1' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON sa.* TO 'sauser'@'localhost';
GRANT ALL PRIVILEGES ON sa.* TO 'sauser'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

# ===== 6. Criar as tabelas e colocar os dados de teste =====
if [ "$1" == "--sem-banco" ]; then
    echo "Pulando a criação das tabelas (--sem-banco)."
else
    mysql --default-character-set=utf8mb4 sa < schema.sql
    mysql --default-character-set=utf8mb4 sa < seed.sql
fi

# ===== 7. Conferir =====
mysql -h 127.0.0.1 -u sauser sa -e "SELECT COUNT(*) AS usuarios FROM users;"
grep -E '^(upload_max_filesize|post_max_size)' /etc/php/$PHPV/apache2/php.ini

if [ "$(pwd)" != "/var/www/html/S.A-Charles" ]; then
    echo "AVISO: o projeto está em $(pwd), fora de /var/www/html/S.A-Charles."
    echo "       O Apache só mostra o que está dentro de /var/www/html."
fi

echo "Pronto! Abra http://$(hostname -I | awk '{print $1}')/S.A-Charles/login.php"
