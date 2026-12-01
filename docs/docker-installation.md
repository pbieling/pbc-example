# Setting up a Demo Project with Docker

This guide describes the installation of a development environment that is not intended for secure production use.

A `Dockerfile` and a `docker-compose.yml` are provided, which you can adapt to your needs.

Using the docker-compose.yml file, you can launch three containers: *web*, *mysql*, and *phpMyAdmin*. The latter provides convenient access to your database(s).

## Installation Steps

1. Create a folder for the Docker project, e.g., `pbc-docker-project`.
2. Install Composer and npm on your system, if not already installed.
3. Run the following command:  
   ```bash
   composer create-project pbieling/pbc-example pbc-example --stability dev
   ```
4. PHP needs access to the directory pbc-example/src/admin  
   ```bash
	sudo chown -R www-data:www-data ./pbc-example/src/admin
	sudo chmod -R 775 ./pbc-example/src/admin
   ```
5. Install the JavaScript packages using npm:  
   ```bash
   cd pbc-example/htdocs/3rd
   npm install
   ```
6. Once these preparations are complete, navigate to the `pbc-example/docker` directory. This folder contains the files required for Docker in this project. If you don't need the scheduler or want to change the timezone, please read also the final notes below.

7. Build the Docker image using the command:  
   ```bash
   docker compose build --no-cache web
   ```
8. Start the containers for Web, MySQL, and phpMyAdmin:  
   ```bash
   docker compose up -d
   ```
9. Open the `pbc-example` application in your browser at <http://localhost:8888> (User: `admin`, Password: `admin`).
10. Open **phpMyAdmin** at <http://localhost:8080> (User: `root`, Password: `password`).

## Final Notes on the Installation Process

During the installation via `docker-compose.yml`, the database dump is automatically imported.  
The test database credentials are already configured for the Docker installation, so no further adjustments are necessary to get started.

For custom extensions, the `entrypoint.sh` and `bootstrap.php` files are located also in the `pbc-example/docker` folder. The latter is called by the shell script, is currently empty, and can be populated with code if needed (e.g., to check application prerequisites).

The time zone for both PHP and MySQL is set to `Europe/Berlin` by default. If necessary, you can make adjustments in the `docker-compose.yml`, `.env`, and `php-timezone.ini` files.  
If you do not intend to use the *PbClasses* task system, you can remove the *cron* invocation from `entrypoint.sh`, as well as the corresponding sections in the `Dockerfile`.

---

[Back to README](../README.md)


