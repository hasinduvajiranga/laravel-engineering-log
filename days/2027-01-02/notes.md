# Eloquent API Supervisor Configuration
## Introduction

This guide provides an overview of how to configure Laravel's Eloquent API supervisor using the `LaravelSupervisor` package.

### Prerequisites

* Laravel 8.x or higher
* `LaravelSupervisor` package installed via composer

## Configuration Steps

1. **Create a new Supervisor instance**

In your `app/Supervisor.php` file, create a new instance of the `Supervisor` class:
```php
class Supervisor extends Model
{
    // ...

    public function getConfiguration()
    {
        return [
            'command' => 'supervisor',
            'interval' => 60,
            'user' => config('app.user'),
            'group' => config('app.group'),
            'autorestart' => true,
            'process_type' => 'background',
        ];
    }

    public function getSupervisordConfig()
    {
        return [
            'program:supervisor' => [
                'command' => 'supervisor',
                'autostart' => true,
                'stdout_logfile' => storage_path('supervisor.log'),
                'stderr_logfile' => storage_path('error.log'),
                'process_type' => 'background',
            ],
        ];
    }
}
```
2. **Register the Supervisor instance in your Laravel application**

In your `config/app.php` file, add the following line to the `aliases` section:
```php
'Supervisor' => \LaravelSupervisor\Supervisor::class,
```
3. **Publish the LaravelSupervisor configuration files**

Run the following command to publish the LaravelSupervisor configuration files:
```bash
php artisan vendor:publish --provider="LaravelSupervisor\ServiceProvider"
```
4. **Configure the supervisor in your `supervisord.conf` file**

Create a new file at `config/supervisord.conf` and add the following contents:
```conf
program:supervisor {
    command = "/usr/bin/supervisorctl"
    autostart = true
    stdout_logfile = /path/to/supervisor.log
    stderr_logfile = /path/to/error.log
    process_type = background
}
```
5. **Restart the supervisor**

Run the following command to restart the supervisor:
```bash
supervisorctl update
```
6. **Verify the supervisor is running**

Use the `supervisorctl` command to verify that the supervisor is running and listening on the correct port.

That's it! With these steps, you should now have a fully configured Laravel API supervisor using Eloquent.