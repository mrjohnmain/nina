# Forms and widgets

## Forms

With the `form` component on, people can build forms at `/admin/form`, without a developer.

1. Create a form, with a reference such as `contact`, and text to show above it.
2. Add its fields, which come next, each with a kind, a placeholder and whether it is required. Drag them into order.
3. Optionally, on its Details, add words that hold a response back as spam, and turn on the captcha.

Each response is emailed to [whoever is notified](users.html#who-to-notify).

Then show it in any view:

```blade
{!! Widget::form('contact') !!}
```

The argument is the form's reference.

### What happens on submission

1. A filled-in honeypot field makes it look like it worked, and stores nothing.
2. Required fields are validated, and the captcha outside the local environment.
3. The response is stored, and shown at `/admin/form/{id}/response`, and with every other form's at `/admin/response`.
4. They are emailed, unless one of those words holds the response back.

Held responses can be released from the admin area. Each step is logged. Submissions are rate limited.

## Widgets

A widget is a small embedded feature, which draws itself and handles its own form. NINA has `form`
and `qr`. A site adds its own in `App\Widgets`, and one with the same name replaces NINA's.

```php
namespace App\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Base;

class Newsletter implements Widget
{
    public function __construct(?Base $model = null)
    {
    }

    public static function load($reference)
    {
        return new self;
    }

    public function render()
    {
        return view('widget.newsletter');
    }

    public function process(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        return 'Thank you for subscribing.';
    }
}
```

Use it by name, with `render` or a method named after it:

```blade
{!! Widget::newsletter() !!}
{!! Widget::render('newsletter', null) !!}
```

Its form posts to the `widget.store` route. Class `widget-form` submits in the background and shows
what `process()` returned:

```blade
<div class="widget">
    {!! Form::open(['route' => ['widget.store', ['newsletter']], 'method' => 'post', 'class' => 'widget-form', 'data-reset-form' => 1]) !!}
        {!! Form::email('email', '', ['class' => 'form-control', 'required']) !!}
        <input type="submit" class="btn btn-primary" value="Subscribe">
    {!! Form::close() !!}
</div>
```

`process()` can return a message, or a whole `Response`.

## QR codes

`/admin/qr` creates them from an address, and `Widget::qr()` embeds the generator. The defaults are in
`nina.qr`.

## Forms of your own

For a form written by hand, `Form` and `Html` build the fields, and the
[class names](frontend.html) handle submission:

```blade
{!! Form::open(['route' => 'contact.store', 'class' => 'ajax-form']) !!}
    {!! Form::text('name', old('name'), ['class' => 'form-control']) !!}
    <button class="btn btn-primary">Send</button>
{!! Form::close() !!}
```

```php
public function store(Request $request)
{
    $request->validate(['name' => 'required|min:2']);

    return $this->sendSuccess('Thank you');
}
```
