# Proyecto Final - Infraestructura Empresarial con Docker y LDAP

## Descripción

Este proyecto implementa una infraestructura empresarial simulada utilizando tecnologías de virtualización y servicios de red. El entorno fue desarrollado sobre Linux mediante WSL y utiliza Docker para contenerizar los diferentes servicios.

La solución integra autenticación centralizada mediante LDAP, una aplicación web desarrollada en PHP, una base de datos MySQL y herramientas de administración y monitoreo.

---

## Tecnologías Utilizadas

* WSL (Windows Subsystem for Linux)
* Ubuntu
* Docker Desktop
* Docker Compose
* OpenLDAP
* phpLDAPadmin
* PHP
* Apache
* MySQL 8
* phpMyAdmin
* Portainer
* Dozzle
* GitHub

---

## Arquitectura

Usuario

↓

Aplicación Web PHP

↓

LDAP (Autenticación)

↓

MySQL (Base de Datos)

---

## Servicios Implementados

| Servicio       | Puerto | Descripción               |
| -------------- | ------ | ------------------------- |
| Aplicación Web | 8080   | Sistema principal         |
| phpLDAPadmin   | 8090   | Administración LDAP       |
| phpMyAdmin     | 8082   | Administración MySQL      |
| Portainer      | 9000   | Administración Docker     |
| Dozzle         | 8888   | Visualización de logs     |
| LDAP           | 389    | Servicio de autenticación |
| MySQL          | 3306   | Base de datos             |

---

## Usuarios LDAP

### Administración

* Usuario: admin1
* Contraseña: 123456

### Soporte

* Usuario: soporte1
* Contraseña: 123456

### Desarrollo

* Usuario: dev1

* Contraseña: 123456

* Usuario: prueba2

* Contraseña: 123456

---

## Roles y Permisos

| Módulo         | Administración | Soporte | Desarrollo |
| -------------- | -------------- | ------- | ---------- |
| WMS            | Sí             | No      | Sí         |
| Etiquetadoras  | Sí             | No      | Sí         |
| Almacén        | Sí             | No      | Sí         |
| Access Points  | Sí             | No      | Sí         |
| Mantenimiento  | Sí             | Sí      | No         |
| Administración | Sí             | No      | No         |

---

## Despliegue

### Iniciar servicios

```bash
docker compose up -d
```

### Ver contenedores

```bash
docker ps
```

### Ver redes Docker

```bash
docker network ls
```

### Detener servicios

```bash
docker compose down
```

---

## Estructura del Proyecto

```text
servibarras-docker/
│
├── docker-compose.yml
├── web/
│   ├── login.php
│   ├── db.php
│   ├── verificar.php
│   ├── wms/
│   ├── etiquetadoras/
│   ├── mantenimiento/
│   ├── almacen/
│   └── ap/
│
├── docs/
└── README.md
```

---

## Autor

Richard Prado

Proyecto Final - Administración de Sistemas Operativos y Servicios de Red.
