# Mettre le nouveau site sur munokolive.com

## État actuel (vérifié le 14/12/2026)

| Élément | Valeur |
| --- | --- |
| `munokolive.com` | 54.36.209.70 — OVH, Apache 2.4, PHP 8.3, WordPress en ligne |
| `www.munokolive.com` | 213.186.33.5 — OVH mutualisé |
| `munokolive.online` | 198.54.125.222 — page de stationnement, pas de site |

Le domaine et l'hébergement sont chez OVH. Il faut un accès à cet hébergement
(panneau OVH, FTP ou SSH) pour remplacer l'ancien site.

## Avant tout : sauvegarde

Ne supprimez rien avant la sauvegarde. Depuis le panneau OVH :

1. Sauvegarde des fichiers : téléchargez tout le dossier `www` par FTP.
2. Sauvegarde de la base : phpMyAdmin → base du site → Exporter (SQL).
3. Gardez les deux fichiers hors du serveur.

## Étapes

1. **Nouveau WordPress** sur le domaine (dernière version, PHP 8.3).
2. **Thème** : téléchargez `munokolive-theme.zip` depuis
   <https://github.com/munokoliveAPP/munokolive-site/releases/latest>,
   puis Apparence → Thèmes → Ajouter → Téléverser un thème → Activer.
   À l'activation, le thème crée les 31 pages, les 5 articles, les menus,
   les images et les coordonnées.
3. **Administrateur** : utilisateur `munokolive`, e-mail `info@munokolive.com`.
4. **Elementor** : Extensions → Ajouter → chercher « Elementor » → Installer → Activer.
5. **Permaliens** : Réglages → Permaliens → « Titre de la publication ».
6. **HTTPS** : activer le certificat SSL OVH, puis forcer HTTPS.
7. **Vérification** : ouvrir l'accueil, le contact, une page, et l'éditeur Elementor.

## Avec WP-CLI (si accès SSH)

```bash
wp core download --locale=fr_FR
wp config create --dbname=BASE --dbuser=UTILISATEUR --dbpass=MOTDEPASSE --dbhost=localhost
wp core install \
  --url=https://munokolive.com \
  --title=Munokolive \
  --admin_user=munokolive \
  --admin_password='MOTDEPASSE_FORT' \
  --admin_email=info@munokolive.com
wp theme install munokolive-theme.zip --activate
wp plugin install elementor --activate
wp rewrite structure '/%postname%/'
```

Le thème installe son contenu de démonstration au premier chargement de
l'administration (`/wp-admin/`).

## Mise à jour du thème plus tard

Deux solutions :

- **Simple** : télécharger le ZIP de la dernière version et le renvoyer par
  Apparence → Thèmes → Ajouter → Téléverser (WordPress remplace l'ancienne).
- **Automatique** : dans GitHub → Settings → Secrets and variables → Actions,
  ajoutez `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD` et `FTP_THEME_PATH`
  (par exemple `/www/wp-content/themes/munokolive-theme`). Puis lancez le
  workflow « Mise en ligne du thème » (onglet Actions → Run workflow).

## Sécurité

- Le mot de passe donné dans la conversation est court. Changez-le après la
  mise en ligne et activez la double authentification.
- Ne mettez jamais un mot de passe ou un token dans un fichier du dépôt.
