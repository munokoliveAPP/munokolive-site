# Munokolive — site WordPress

Site en ligne : <https://munokolive.com> — administrateur `munokolive`.

Thème sur mesure `munokolive-theme` + Elementor.
Couleurs officielles du logo : bleu `#0A1E82`, jaune `#FFD400`, rouge `#F50505`, orange `#FF5A00`.

Le logo garde ses couleurs d’origine partout : en-tête et pied de page l’affichent sur une plaque blanche, pour rester lisible sur le fond sombre. L’icône du site (favicon) reprend le logo complet sur fond blanc. Pour changer le logo : Apparence → Personnaliser → Identité du site → Logo.

## 1. Voir le site en local

```bash
./node_modules/.bin/wp-playground-cli server --auto-mount=./munokolive-theme --blueprint=blueprint.json --port=9400 --login
```

Ouvrir http://127.0.0.1:9400 — vous êtes connecté en administrateur.
La base de données locale vit en mémoire : au redémarrage, le contenu de démonstration est réinstallé.

## 2. Installer sur un vrai hébergement

Le guide complet pour remplacer l'ancien site et brancher le domaine `munokolive.com` est dans [`deploy/README.md`](deploy/README.md). Le site tourne sur Coolify, avec WordPress + MariaDB et un certificat automatique.

1. Copier le dossier `munokolive-theme` dans `wp-content/themes/`.
2. Dans WordPress : **Apparence → Thèmes → Munokolive → Activer**.
3. À l'activation, le thème crée les pages, les articles, les menus et les réglages.
4. Vérifier **Réglages → Permaliens** = « Titre de la publication ».
5. Installer l'extension **Elementor** (Extensions → Ajouter → Elementor → Installer → Activer).

## 3. Modifier les images (sans code)

**Apparence → Personnaliser** :

- *Munokolive — Images du site* : images des trois pôles et de la présentation.
- *Munokolive — Mot du président* : photo, nom, fonction, message, lien.
- *Munokolive — Bandeau d'accueil* : image du bandeau, titres, boutons.
- *Munokolive — Coordonnées* : téléphone, deux e-mails, texte de la barre du haut.
- *Munokolive — Réseaux sociaux* : liens Facebook, Instagram, YouTube, TikTok, WhatsApp.
- *Identité du site* : logo et icône du site.

Chaque image du thème se remplace donc sans toucher au code. Elementor sert à modifier le contenu des pages (texte, images, sections).

## 4. Écrire un article

1. **Articles → Ajouter un article**.
2. Écrire le titre et le texte.
3. Colonne de droite → **Image mise en avant** → *Définir l'image mise en avant*.
4. Choisir une catégorie (Music, Media, Food, Entrepreneuriat, Témoignages).
5. **Publier**.

L'article apparaît automatiquement sur l'accueil et dans *Actualités*.

## 5. Modifier une page avec Elementor

1. **Pages → Toutes les pages** → survoler une page → **Modifier avec Elementor**.
2. Glisser un widget *Image* ou *Texte* pour remplacer un contenu.
3. **Mettre à jour**.

## 6. Menus

**Apparence → Menus** : le menu *Principal* contient déjà les sous-menus (Qui sommes-nous, Notre vision, Nos services, Nos actions, Rejoindre, Actualités).
Le menu *Pied de page* contient les pages légales.

## 7. Coordonnées du site

- Téléphone / WhatsApp : +225 05 84 08 46 12
- E-mails : info@munokolive.com — munokolive@gmail.com
- Adresse : Abidjan, Côte d'Ivoire

Ces valeurs se changent dans **Personnaliser → Munokolive — Coordonnées**.

## 8. Formulaire de contact

Le formulaire envoie un e-mail à l'adresse principale du site.
Sur un hébergement réel, installer une extension SMTP (par exemple *WP Mail SMTP*) pour garantir la réception.

## Fichiers utiles

- `munokolive-theme/style.css` : fiche du thème.
- `munokolive-theme/assets/css/theme.css` : design complet.
- `munokolive-theme/assets/js/theme.js` : menu mobile, animations, barre de progression.
- `munokolive-theme/inc/demo-content.php` : installation du contenu.
- `munokolive-theme/inc/demo-pages.php` : textes des pages.
- `munokolive-theme/inc/customizer.php` : réglages du personnaliseur.
- `munokolive-theme/assets/img/` : logo, photo du président, images des pôles.
