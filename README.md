<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Promps

tengo tres tablas, cargos, ventas y distribucion; distribucion hace referencia al sitio que se esta comprando (un asiento en un teatro) cargos hace referencia a la pension o matricula que se esta pagando y venta guarda las ventas que puede tener en sus detalles la compra de un asiento en una obra o el pago de matricula y primra cuota de un taller del negocio que usa esta bdd; la duda la tabla detalles puede usar realciones polimorficas para no crear una columnas cargo_id y ditribucion_id?

Te cuento mi laravel, es el 12, es el mas reciente, y estoy usando un libreria llamada: laravel-livewire-tables que me permite crear componentes como estos: app\Livewire\FilmTable.php ;dicho componente muestra una tabla con todos los films, y llama a la vista actions cuando se clica en los botones de edicion, y justo ahí creo que se envía el film seleccionado, con el segundo parametro de route pero el error creo que dice que no llega dicho parametro o llega null en este vista: resources\views\admin\films\actions.blade.php

-sobre el despues del login
Tengo un proyecto de Laravel 12 con Livewire y WireUI, te explico de que va para que luego me ayudes con un problema que tengo, después de logearte se nos redirecciona a la vista: resources\views\admin\dashboard.blade.php, que en su interior se usa el componente de clase app\View\Components\AdminLayout.php que a su vez invoca a la vista resources\views\layouts\admin.blade.php

-sobre actualizar films (de abajo a arriba)
resources\views\admin\films\index.blade.php
app\Livewire\FilmTable.php tiene una columna acciones que tiene botones para actualizar y borrar, ambos estan definidos en la vista parcial: resources\views\admin\films\actions.blade.php; si precionas en editar se carga la vista resources\views\admin\films\edit.blade.php en la zona de .... 