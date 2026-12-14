# Déploiement sur munokolive.com

## État actuel (14/12/2026)

| Élément | Valeur |
| --- | --- |
| Domaine | `https://munokolive.com` (apex, HTTPS) |
| Hébergeur | Coolify `https://coolify.munokolive.com`, serveur `localhost` (54.36.209.70) |
| Projet Coolify | « MES SITES WEB » |
| Service Coolify | « Munokolive WordPress » — WordPress + MariaDB 11 |
| UUID du service | `9zqy2lojaxx7jcmjqgcaubmi` |
| Volumes | `wordpress-files` (fichiers) et `mariadb-data` (base) |
| Certificat SSL | Let's Encrypt automatique (Traefik de Coolify) |
| Thème | `munokolive-theme` (ce dépôt), actif |
| Extension | Elementor 4.4.3, active |
| Administrateur | `munokolive` — e-mail `info@munokolive.com` |
| Ancien site | supprimé le 14/12/2026, après vérification du nouveau |

## Ce qui se passe au déploiement

1. Coolify démarre `wordpress:latest` et `mariadb:11`.
2. Le domaine est posé par la variable `SERVICE_FQDN_WORDPRESS`.
3. Traefik crée le certificat et redirige HTTP vers HTTPS.
4. Le thème reste actif : les fichiers sont dans le volume `wordpress-files`.

## Mettre à jour le thème

**Solution simple**

1. Ouvrir <https://munokolive.com/wp-admin/theme-install.php>.
2. Téléverser `munokolive-theme.zip` (dernière version du dépôt).
3. WordPress remplace l'ancienne version.

**Avec l'API Coolify**

```bash
# Redéployer le service (reprend l'image et les fichiers actuels)
curl -X POST "https://coolify.munokolive.com/api/v1/deploy?uuid=9zqy2lojaxx7jcmjqgcaubmi" \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

## Sauvegarder

- Base : Coolify → service « Munokolive WordPress » → onglet *Backups*,
  puis configurer un stockage S3.
- Fichiers : `wordpress-files` (volume Docker).

## Revenir en arrière

- Le service garde le volume `wordpress-files` : renvoyer un ancien ZIP du
  thème suffit à revenir au design précédent.
- La base peut être ramenée depuis une sauvegarde.

## Ancien hébergement OVH

L'ancien WordPress (service Coolify « MUNOKOLIVE site web ») a été supprimé.
`www.munokolive.com` pointe encore vers l'ancien mutualisé OVH
(`213.186.33.5`). Pour que `www` affiche aussi le nouveau site :

1. Chez OVH, dans la zone DNS : `www` en `CNAME` vers `munokolive.com`.
2. Dans Coolify, ajouter `https://www.munokolive.com` aux domaines du service.
3. Redéployer.

## Sécurité

- Changez le mot de passe administrateur après la mise en ligne et activez la
  double authentification.
- Ne mettez jamais un mot de passe ou un token dans ce dépôt.
