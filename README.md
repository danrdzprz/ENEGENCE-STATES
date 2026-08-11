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
```

## Requisitos

- `Docker`

## Instalación

* Clonar repositorio
* Copiar .env.example como .env
* En la carpeta .docker copiar .env.example como .env
* En directorio .docker ejecutar docker compose up -d
* Entrar al contenedor => docker exec -ti enegence-states-app bash
* Correr migraciones => php artisan migrate
* Generar Appplication key => php artisan key:generate
* En el directorio raiz ejecutar ( fuera del contenedor ) => npm install y después npm run build

## URL de temporal del proyecto
https://test.devone.dpdns.org