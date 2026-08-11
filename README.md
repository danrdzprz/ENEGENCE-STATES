<h1 align="center"> Enegence - Prueba técnica  </h1>

## :hammer: Librerías usadas

- `bootstrap`: Para las vistas
- `yntech/domain-forge`: Diseño de arquitectura hexagonal

## Comandos

```bash

# levantar contenedores
$ docker compose up -d

# bajar contenedores
$ docker compose down

# actualizar registros de los estados dentro del contenedor de php
$ php artisan states:sync-from-inegi
```

## Requisitos

- `Docker`
- `Node version 20`

## Instalación

* Clonar repositorio
* Copiar .env.example como .env
* En la carpeta .docker copiar .env.example como .env
* En directorio .docker ejecutar docker compose up -d
* Entrar al contenedor de php => docker exec -ti enegence-states-app bash
* Correr migraciones => php artisan migrate
* Generar Appplication key => php artisan key:generate
* En el directorio raiz del proyecto => npm install y después npm run build

## URL de temporal del proyecto
https://test.devone.dpdns.org