# 🎰 SkinDiff - CS2 Lootbox Simulator

**SkinDiff** es una aplicación web full-stack que replica la lógica de los sistemas de apertura de cajas presentes en juegos como CS2.

Permite a los usuarios interactuar con un sistema basado en probabilidades, gestionando saldo virtual y obteniendo recompensas aleatorias en forma de skins.

Este proyecto está orientado a demostrar:

* Diseño de APIs REST
* Integración frontend-backend
* Gestión de estados y datos persistentes
* Simulación de sistemas probabilísticos


## 🧱 Arquitectura

```
/backend   → API REST (Symfony)
/frontend  → Cliente web (Next.js)
```

### 🔧 Backend

* API desarrollada con Symfony
* Gestión de usuarios, saldo y cajas
* Lógica de probabilidades para drops

### 💻 Frontend

* Aplicación en Next.js
* Consumo de API REST
* Interfaz para interacción del usuario


## ⚙️ Tecnologías

* Backend: PHP (Symfony)
* Frontend: Next.js (React)
* Base de datos: PostgreSQL
* ORM: Doctrine


## 🖥️ Demo visual

### 🎁 Apertura de caja

![Abrir caja](docs/Animation.gif)

### 🏠 Página principal

![Home](docs/home.png)

### 📦 Vista de caja

![Case](docs/case.png)

### 🛠️ Crear caja

![Create](docs/create.png)
 
##  📦 Instalación
### 🔧 Backend (Symfony)

```bash
cd backend
composer install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php bin/console lexik:jwt:generate-keypair
symfony server:start
```

📍 [http://localhost:8000](http://localhost:8000)


### 💻 Frontend (Next.js)

```bash
cd frontend
npm install
npm run build
npm run start
```

📍 [http://localhost:3000](http://localhost:3000)


## 🧪 Funcionalidades

* Registro e inicio de sesión
* Sistema de saldo virtual
* Apertura de cajas con probabilidades
* Obtención de skins aleatorias
* Creación de cajas personalizadas


## 👨‍💻 Autor

Lautaro Pereyra Dal Seno