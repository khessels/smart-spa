<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

this project is based on bootstrap vue3 with blade and javascript.(NO typescript).
We use the spatie permission module to attach roles and permissions to users. These roles and permissions are defined in the constants config file.
We use sanctum for api authentication.

the khessels/response-format module to format the response data when we use the api.
see the response-format.md file in the docs directory for more information

We use a homegrown headless cms which is defined in the khessels/cms module and we use 
The cms uses what we call translation tags which get translated by the server per manual request.
see the cms-content.md file in the docs directory for more information

All html or text content needs to go through this mechanism, meaning we do not have any hardcoded text in the sources

This site audience target is swimming pool \ jacuzzi \Sauna owners as well as spa opperators that opperate multiple machines at once on a commercial base.

We also have maintenance\ installation and equipment vendor companies. 

We will provide a dashboard for each of the roles.

The site is called smart-spa.
the goal is to provide an easy to use interface to each of the roles to opperate and maintain their equipment.

Smart-Spa opperates equipment, signals maintenance, detects probable failures sets up machine operating schedules or detects possible future failing equipment based on sensor data we aquire from our products. We also want to opperate equipment from other brands like pentair. for this end we use brand translation boards that translate commands from smart-spa to commands from for example pentair equipment and software.

We rely in a subscription model for our equipment, so we need invoicing, accounting and management for that


