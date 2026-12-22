# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003248 |
| **Nom et prénom** | ANDRIANAMBAHY VOHARIMPITIA ANDREAS |
| **Date** | 21/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/voary030/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | X | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | X |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | ☐ | X | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 22h36 | 1 | Remplissage des pontilles  | pas de dificulter | remplir les balise div et remplir les href avec les lien aproprier |
| 23h33 | 2 | Remplissage des pontillés | Distinguer le rôle de `id` et de `name` | Comprendre que `id` identifie le champ dans la page et que `name` nomme la donnée envoyée au serveur |
| 18h38 | 3 | Se documenter et réaliser la partie 3 | J'ai dû reprendre les notions depuis le début pour maîtriser Bootstrap | Reprendre les bases et apprendre les classes Bootstrap en les appliquant progressivement aux pages |
| 19h40 | 4 | Étudier les sélecteurs CSS et la navigation responsive | Comprendre comment cibler tous les éléments d'un conteneur et comment fonctionne le menu mobile | Distinguer les sélecteurs de balise, de classe, d'identifiant et universel, puis comprendre le lien entre le bouton et la zone repliable |
| 20h03 | 5 | Créer `detail.html` à partir de la maquette, avec les informations du matériel, le lien d'emprunt et l'historique | Transformer la maquette en structure HTML responsive | Organiser la page en sections sémantiques et utiliser les composants Bootstrap pour la fiche et l'historique |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert a dire au navigateur comment se comporter sur tel ou tel plateforme, ca sert sur le responsive design 
et il faut separer thead et tbody dans une table car thead veut dire l'en tete du table et tbody c'est le corp donc il faut logiquement separer les nom des colonnes des donnnes du tables 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : la difference entre id et name,  
id: sert pour donne une cle au balise pour l'identifiant utiliser en css (selectionneur)
name: sert a identifier et attribuer le nom du variable a utiliser dans php
->c'est le name quon utilisera dans la seance 2

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : <= 768 px

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  
- **Réponse retenue** (résumé) :  
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (réponses assistées par l'IA)

**1\. Quatre balises sémantiques de structure et leur rôle**

`header` présente l'en-tête, `nav` regroupe les liens de navigation, `main` contient le contenu principal et `footer` présente le pied de page.

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

Le `for` du `label` doit correspondre à l'`id` du champ. Cette association identifie le champ pour les technologies d'assistance et permet notamment de le sélectionner en cliquant sur son libellé.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

À 500 px, le breakpoint `md` n'est pas atteint et la colonne occupe toute la ligne. À 900 px, `md` s'applique et la colonne occupe 6 colonnes sur 12, soit la moitié de la largeur.

**4\. Différence entre `container` et `container-fluid`**

`container` a une largeur maximale qui dépend du breakpoint, avec des marges latérales. `container-fluid` occupe 100 % de la largeur disponible à tous les breakpoints.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

Dans les pages du projet, `style.css` est chargé après Bootstrap : à spécificité égale et sans `!important`, sa déclaration l'emporte. Une spécificité plus élevée ou `!important` peut modifier cette priorité.

**6\. Intérêt et coût d'un framework CSS**

Un framework CSS accélère la mise en page et fournit des styles cohérents et responsive. En contrepartie, il faut apprendre ses conventions, charger sa dépendance et parfois ajouter des règles pour personnaliser ses composants.

---

## 7\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | X |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé