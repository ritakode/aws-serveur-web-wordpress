# Serveur web WordPress et FTP sur AWS

Mise en place d'un serveur Linux sur AWS EC2 qui héberge **Tako Tako**, un site de restaurant de takoyaki fictif au style manga.

![Page d'accueil](captures/01-accueil.png)

## Architecture

| Élément | Choix |
| --- | --- |
| Hébergement | AWS EC2 (t3.small, région eu-north-1) |
| Système | Ubuntu Server |
| Serveur web | Nginx + PHP-FPM |
| Base de données | MariaDB |
| CMS | WordPress 7.2 |
| Transfert de fichiers | vsftpd (mode passif) |
| Administration | SSH par paire de clés, depuis PowerShell |

## Étapes réalisées

1. Connexion SSH avec une clé privée.
2. Installation de Nginx et mise en ligne d'une première page HTML statique.
3. Installation de vsftpd et création d'un utilisateur dédié.
4. Installation de MariaDB et PHP, création d'une base et d'un compte limité à cette base.
5. Installation de WordPress et configuration d'un site Nginx.
6. Création et publication de la page d'accueil avec un script PHP ([manga.php](manga.php)).

## Sécurité

Règles entrantes du groupe de sécurité :

| Port | Usage | Source |
| --- | --- | --- |
| 22 | SSH | Mon IP uniquement |
| 80 | HTTP | Mon IP uniquement |
| 21 | FTP | Mon IP uniquement |
| 40000-40100 | FTP passif | Mon IP uniquement |

![Règles entrantes](captures/05-regles-entrantes.png)

**Limites connues** (environnement de TP) : HTTP et FTP ne sont pas chiffrés. Pour une mise en production : nom de domaine, certificat HTTPS et remplacement du FTP par SFTP.

## Vérifications

![Services actifs et configuration Nginx valide](captures/04-services.png)

![Instance en cours d'exécution](captures/03-instance-ec2.png)

## Le site

![Le menu](captures/02-menu.png)

![Infos pratiques](captures/02b-infos.png)

![Tableau de bord WordPress](captures/02c-tableau-de-bord.png)

## Reproduire

Fichiers de configuration dans [config/](config/) (remplacer `IP_PUBLIQUE`). Une fois WordPress installé dans `/var/www/wordpress` :

```bash
sudo -u www-data php manga.php
```

## Compétences travaillées

Linux, SSH, Nginx, PHP-FPM, MariaDB, WordPress, FTP, groupes de sécurité AWS.
