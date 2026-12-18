# MAX 

[![API MAX](https://img.shields.io/badge/Official_API_doc-MAX-8f3fff?logo=message-square&style=flat-square)](https://dev.max.ru/docs)
[![Project Status](https://img.shields.io/badge/Status-In%20development-orange.svg)](https://github.com/VioletSun/MAX/blob/main/TODO.md)

[![Laravel versions](https://badge.laravel.cloud/badge/wendelladriel/laravel-expressive?style=flat)](https://github.com/VioletSun/MAX)
[![Laravel](https://img.shields.io/badge/LaravelPackage-available-success?logo=laravel&style=flat-square)](https://github.com/VioletSun/MAX)
[![Latest Version on Packagist][ico-version]][link-packagist]
[![PHP version](https://img.shields.io/badge/php-8.2-3wefg3.svg?style=flat-square)](https://github.com/VioletSun/MAX)
[![Total Downloads][ico-downloads]][link-downloads]
![GitHub code size in bytes](https://img.shields.io/github/languages/code-size/VioletSun/MAX)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

## Functionality

`violetsun/max` is a Laravel package for integration with the official MAX API.

The package provides a convenient way to work with MAX bots and chats directly from a Laravel application: sending messages, uploading files, working with attachments, handling chats and users, and using a fluent message builder.

### Main features

- Integration with the official MAX API.
- Laravel facade for simple API calls.
- Sending text messages to chats and users.
- Editing and deleting messages.
- Fluent `MessageBuilder` for building complex messages.
- Support for message attachments:
    - images;
    - videos;
    - audio;
    - files;
    - stickers;
    - contacts;
    - locations;
    - shared links;
    - inline keyboards.
- Uploading local files to MAX and using returned upload tokens.
- Inline keyboard builder with support for:
    - callback buttons;
    - link buttons;
    - geolocation request buttons;
    - contact request buttons;
    - open app buttons;
    - message buttons;
    - clipboard buttons.
- Eloquent models for storing MAX users and chats.
- Many-to-many relation between MAX chats and MAX users.
- Optional saving of update data in the application database.
- Optional queue support for processing updates.
- Publishable config, migrations, models, assets and services.

### Laravel integration

The package registers a Laravel service provider and exposes the MAX API client through the `MAX` facade:


## Installation

Installing root certificates for working with the MAX API2
- Download root certificates https://www.gosuslugi.ru/crt
- Install certificates ```sudo cp CERTIFICATE_NAME.crt /usr/local/share/ca-certificates/```
- Update the certificate store ```sudo update-ca-certificates```

Via Composer
```bash
composer require violetsun/max
```

Package vendor publish
```bash
php artisan vendor:publish --provider="VioletSun\MAX\MAXServiceProvider"
```
or
```bash
php artisan vendor:publish --tag=max-config
php artisan vendor:publish --tag=max-migrations
php artisan vendor:publish --tag=max-models
php artisan vendor:publish --tag=max-assets
php artisan vendor:publish --tag=max-services
```

Migrations (after vendor publish)
```bash
php artisan migrate
```

.env
```bash
MAX_API_KEY="YOUR_MAX_API_KEY"
```

## Usage

**Send message**

```php
MAX::sendMessage(
    1234567890, 
    [
        'text' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.'
        // there will be more to come...
    ]
);
```

**Send message with MessageBuilder**

```php
Max::builder()
    ->chatId(1234567890)
    ->text("Lorem Ipsum is simply dummy text of the printing and typesetting industry.")
    ->attachments(function (AttachmentsBuilder $builder) {
        $builder->image(
            token: "TOKEN_IMAGE"
        );
        $builder->image(store: public_path('image.png'));
        $builder->video(
            token: "TOKEN_VIDEO"
        );
        $builder->inlineKeyboard(
            $builder->row(
                $builder->button->link(
                    text: "Lorem Ipsum 1",
                    url: "https://max.ru",
                ),
                $builder->button->callback(
                    text: "Lorem Ipsum 2",
                    payload: "lorem-ipsum-2",
                )
            ),
            $builder->button->callback(
                text: "Lorem Ipsum 3",
                payload: "lorem-ipsum-3",
            )
        );
    })
    ->send();
```

**Send message with Queue**

Messages queued without an explicit priority use `99`. Lower priority values are processed first; messages with the same priority are processed in queue order.

```php
Max::builder()
    ->chatId(1234567890)
    ->text("Urgent message")
    ->priority(1)
    ->queue();
```

The default priority can be used when no ordering preference is needed:

```php
Max::builder()
    ->chatId(1234567890)
    ->text("Lorem Ipsum is simply dummy text of the printing and typesetting industry.")
    ->queue();
```

```php
$queueMessage = MaxMessageQueue::query()->first();
$queueMessage?->sendQueuedMessage();
```

or in routes/console.php
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('max:message-queue:handle')
    ->everyThirtySeconds()
    ->withoutOverlapping();
```

After this, the Laravel scheduler should be started:
```php
php artisan schedule:work
```

For production, it is usually run via cron every minute:
```shell
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```


## Change log

Please see the [changelog](changelog.md) for more information on what has changed recently.

## Testing

```bash
composer test
```

## Contributing

Please see [contributing.md](contributing.md) for details and a todolist.

## Security

If you discover any security related issues, please email demettriss@gmail.com instead of using the issue tracker.

## Credits

- [demettriss][link-author]
- [All Contributors][link-contributors]

## License

[license file](LICENSE)

[ico-version]: https://img.shields.io/packagist/v/violetsun/max.svg?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/violetsun/max.svg?style=flat-square
[ico-travis]: https://img.shields.io/travis/violetsun/max/master.svg?style=flat-square
[ico-styleci]: https://styleci.io/repos/12345678/shield

[link-packagist]: https://packagist.org/packages/violetsun/max
[link-downloads]: https://packagist.org/packages/violetsun/max
[link-travis]: https://travis-ci.org/violetsun/max
[link-styleci]: https://styleci.io/repos/12345678
[link-author]: https://github.com/violetsun
[link-contributors]: ../../contributors
