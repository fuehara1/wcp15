# 📦 MiCorreo – Flujo de Trabajo Git (README)

Este documento define el **flujo de trabajo oficial** para el desarrollo en el proyecto **MiCorreo**, alojado en GitLab:

🔗 **Repositorio:** `http://gitlab.correo.local/wcp/wcp15.git`  


El objetivo es asegurar un proceso claro y seguro para llevar cambios desde el desarrollo local hasta **producción**, pasando por etapas controladas de pruebas y revisión.

---

# 🏗️ Ramas del repositorio

- `desa` → Desarrollo diario de los devs
- `test` → Validación con usuario de Correo
- `pre_prod` → Rama **protegida** previa a producción (solo por MR)
- `master` → Producción (solo por **tags**)

> Los desarrolladores **no pueden pushear** a `pre_prod` ni a `prod`.

---

# 🏗️ Entornos donde el código está funcionando

- `desarrollo` → `https://wcpzd.correo.local/MiCorreo/public/` refleja el código deployado en la rama `desa`
- `test` → `https://wcpzt.correo.local/MiCorreo/public/` refleja el código deployado en la rama `test`
- `produccion` → `https://www.correoargentino.com.ar/MiCorreo/public` refleja el código deployado en la rama `master`


> Cuando se deploya a las ramas correspondientes se debe esperar un minuto para que los cambios impacten.

---

# 🧑‍💻 1. Configuración del entorno local

## 1.1. Clonar el repositorio

```
git clone http://gitlab.correo.local/wcp/wcp15.git
cd wcp15
git checkout master
git pull origin master
```

## 1.2. Antes de iniciar cada tarea

```
git checkout master
git pull origin master
```

---

# 🚧 2. Desarrollo de funcionalidades

Trabajar siempre partiendo desde `master` porque es el código que existe en producción.

## Crear una rama feature

Siempre crear una nueva rama para desarrollar un nuevo feature.
```
git checkout -b feature/nombre-tarea
```

---

# 🧪 3. Pruebas unitarias en local

```
php artisan test
# o
./vendor/bin/phpunit
```

> Siempre realizar pruebas unitarias. Si fallan, no se puede avanzar a los siguientes entornos.

---

# 💾 4. Commit a desa

Una vez que terminaste de desarrollar y probaste tu feature en tu entorno local debes pasarlo a `desa` para ver como se ve en un entorno similar al productivo.
```
git add .
git commit -m "Descripción clara del cambio"
```

Ahora debes **mergear** tu rama con la rama `desa`:

```
git checkout desa
git pull origin desa
git merge feature/nombre-tarea
```
En este momento podés ver tus cambios en el entorno de desa

---

# 🧪 5. Enviar cambios a test
De la misma manera, una vez que estés seguro de que tu feature es correcta, debés llevar tus cambios a test para ser validados por el usuario
```
git log --oneline → guardá el hash de tu commit [hash]
git checkout test
git pull
git cherry-pick [hash]
git push
```

Validá con el usuario la funcionalidad desarrollada.

---

# ✔️ 6. Squash de commits (luego de que el usuario aprueba)
En la práctica quizas tengas más de un commit para cubrir una funcionalidad, pero debés tener uno solo para enviarlo a producción.
1. Ver commits:

```
git log --oneline
```

2. Unificar (ejemplo: últimos 3):

```
git rebase -i HEAD~3
```

3. Subir historial limpio:

```
git push origin master:test --force-with-lease
```

---

# 🔀 7. Merge Request a pre_prod
Una vez que el usuario apruebe tu feature, debes crear un Merge Request para que se mergee a pre_prod.

Configurar MR:

- **Source:** `test`
- **Target:** `pre_prod`

Completar título y descripción técnica.

---

# 🏷️ 8. Crear tag en pre_prod

```
git checkout pre_prod
git pull origin pre_prod
git tag -a vX.Y.Z -m "Release MiCorreo vX.Y.Z"
git push origin vX.Y.Z
```

---

# 🚀 9. Deploy a producción

1. Tomar el tag:

```
git fetch --tags
git checkout vX.Y.Z
```

2. Deploy en nodo1
3. Smoke tests
4. Deploy completo

---

# 🧩 10. Resumen del flujo

1. Trabajar desde `master`
2. Desarrollo en local
3. Pruebas unitarias
4. Push a test
5. Validación usuario
6. Squash
7. MR → pre_prod
8. Tag
9. Deploy prod
