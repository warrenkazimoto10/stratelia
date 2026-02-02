# Configuration MySQL pour Accès Distant

Ce guide explique comment configurer MySQL sur LWS pour permettre à `stratelia-ai-assistant` (sur VPS) d'accéder à la base de données.

## 🔐 Option 1 : Créer un utilisateur MySQL pour l'accès distant

### Sur le serveur LWS (via phpMyAdmin ou SSH)

```sql
-- 1. Créer un utilisateur dédié pour l'assistant IA
CREATE USER 'stratelia_ai'@'IP_DU_VPS' IDENTIFIED BY 'mot_de_passe_securise_et_long';

-- 2. Accorder les permissions nécessaires
-- Pour les opérations de lecture (READ)
GRANT SELECT ON nom_base_stratelia.* TO 'stratelia_ai'@'IP_DU_VPS';

-- Pour les opérations CRUD (si nécessaire)
GRANT SELECT, INSERT, UPDATE, DELETE ON nom_base_stratelia.* TO 'stratelia_ai'@'IP_DU_VPS';

-- 3. Appliquer les changements
FLUSH PRIVILEGES;

-- 4. Vérifier les permissions
SHOW GRANTS FOR 'stratelia_ai'@'IP_DU_VPS';
```

### Si vous ne connaissez pas l'IP du VPS

```sql
-- Autoriser depuis n'importe quelle IP (moins sécurisé)
CREATE USER 'stratelia_ai'@'%' IDENTIFIED BY 'mot_de_passe_securise_et_long';
GRANT SELECT, INSERT, UPDATE, DELETE ON nom_base_stratelia.* TO 'stratelia_ai'@'%';
FLUSH PRIVILEGES;
```

> ⚠️ **Sécurité :** Utiliser `%` autorise l'accès depuis n'importe quelle IP. Préférez spécifier l'IP du VPS si possible.

## 🔧 Option 2 : Configurer MySQL pour accepter les connexions distantes

### Sur le serveur LWS (si accès SSH)

1. **Modifier la configuration MySQL :**

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

2. **Commenter ou modifier la ligne `bind-address` :**

```ini
# bind-address = 127.0.0.1
# Ou
bind-address = 0.0.0.0
```

3. **Redémarrer MySQL :**

```bash
sudo systemctl restart mysql
```

4. **Vérifier que MySQL écoute sur toutes les interfaces :**

```bash
sudo netstat -tlnp | grep mysql
```

## 🔒 Option 3 : Utiliser un tunnel SSH (Plus sécurisé)

Si vous ne pouvez pas ouvrir MySQL à distance, utilisez un tunnel SSH :

### Sur le VPS (stratelia-ai-assistant)

```bash
# Créer un tunnel SSH vers la base de données LWS
ssh -L 3307:127.0.0.1:3306 utilisateur@lws-ip -N

# Dans un autre terminal, configurer .env pour utiliser le tunnel local
# DB_STRATELIA_HOST=127.0.0.1
# DB_STRATELIA_PORT=3307
```

### Automatiser avec systemd (service permanent)

Créer `/etc/systemd/system/mysql-tunnel.service` :

```ini
[Unit]
Description=MySQL SSH Tunnel to LWS
After=network.target

[Service]
Type=simple
User=root
ExecStart=/usr/bin/ssh -N -L 3307:127.0.0.1:3306 utilisateur@lws-ip -o ServerAliveInterval=60 -o ServerAliveCountMax=3
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Activer :
```bash
sudo systemctl enable mysql-tunnel
sudo systemctl start mysql-tunnel
```

## 🧪 Tester la connexion

### Depuis le VPS

```bash
# Tester la connexion MySQL
mysql -h IP_DU_SERVEUR_LWS -u stratelia_ai -p nom_base_stratelia

# Ou depuis PHP
php -r "
\$pdo = new PDO('mysql:host=IP_DU_SERVEUR_LWS;dbname=nom_base_stratelia', 'stratelia_ai', 'mot_de_passe');
echo 'Connexion réussie !';
"
```

### Depuis stratelia-ai-assistant

```bash
cd /var/www/stratelia-ai-assistant
php artisan tinker

# Dans tinker
DB::connection('stratelia')->table('piliers')->count();
```

## 🔐 Sécurité

1. **Utiliser des mots de passe forts** (minimum 16 caractères, alphanumériques + symboles)
2. **Limiter les permissions** : Ne donner que les permissions nécessaires
3. **Utiliser des IPs spécifiques** plutôt que `%`
4. **Activer SSL pour MySQL** (si supporté) :
   ```sql
   ALTER USER 'stratelia_ai'@'IP_DU_VPS' REQUIRE SSL;
   ```
5. **Surveiller les connexions** :
   ```sql
   SHOW PROCESSLIST;
   ```

## 📝 Configuration dans .env

Sur le VPS (`stratelia-ai-assistant/.env`) :

```env
DB_STRATELIA_HOST=IP_DU_SERVEUR_LWS
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=stratelia_ai
DB_STRATELIA_PASSWORD=mot_de_passe_securise_et_long
```

## ⚠️ Dépannage

### Erreur : "Access denied for user"
- Vérifier le nom d'utilisateur et le mot de passe
- Vérifier que l'utilisateur existe : `SELECT user, host FROM mysql.user;`
- Vérifier les permissions : `SHOW GRANTS FOR 'stratelia_ai'@'IP_DU_VPS';`

### Erreur : "Can't connect to MySQL server"
- Vérifier que MySQL écoute sur l'interface réseau (pas seulement localhost)
- Vérifier le firewall : `sudo ufw status`
- Vérifier que le port 3306 est ouvert

### Erreur : "Connection timed out"
- Vérifier que le port 3306 n'est pas bloqué par le firewall
- Vérifier la configuration réseau du serveur LWS
- Tester avec `telnet IP_DU_SERVEUR_LWS 3306`
