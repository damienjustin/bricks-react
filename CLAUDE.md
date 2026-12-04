# Règles du dépôt

- Chaque mise à jour du plugin change sa version : `npm run release -- patch` (correction), `minor` (nouveauté) ou `major`, avant de commiter. Le script met à jour l'en-tête de `bricks-react-bits.php`, `RBB_VERSION`, `readme.txt`, `package.json` et `package-lock.json`, puis recompile. Une seule montée de version par mise à jour, même s'il y a plusieurs commits.
- Ne pas pousser sur `main` sans accord : chaque push publie une release installée automatiquement sur tous les sites.
- Le dépôt et le zip restent privés (licence React Bits MIT + Commons Clause).
