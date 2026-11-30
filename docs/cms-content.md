# Using the `@c` translation tag

This project uses a custom Blade directive supplied by the `khessels/cms` package. It is not part of Laravel itself, and it is not the same as Laravel's `__()` or `@lang` helpers.

The directive looks up a content record using its key, current language, and (optionally) page. It renders the saved translation when one exists, otherwise it renders the provided default. The tag does not automatically translate text: translations must be supplied through the CMS or another content source configured for the package.

## Basic usage

```blade
@c([
    'key' => 'home.hero.title',
    'mimetype' => 'text/text',
    'page' => $page,
    'default' => 'Connected ideas, engineered into working prototypes.',
])
```

Use a unique, stable key for each piece of content. Dot-separated names such as `home.hero.title` are a useful convention, but the key is an identifier, not a Laravel language-file path. Changing a key means the CMS sees it as a different content item.

### Parameters

| Parameter | Effective default when omitted |
| --- | --- |
| `key` | Required; there is no default. |
| `default` | The `key` value. Prefer supplying readable fallback text. |
| `page` | No page scope (shared/global content). It does not default to `$page`. |
| `mimetype` | `config('cms.default_mimetype')`. The package's default is `text/plain`; this project's config defaults to `text/html` and can be changed with `CMS_DEFAULT_MIMETYPE`. |
| `editable` | No in-page editing wrapper. Pass `true` explicitly to request editing metadata for supported saved content. |

## Shorter calls using defaults

For shared plain text, the tag can be shortened to just its key and fallback:

```blade
@c(['key' => 'common.continue', 'default' => 'Continue'])
```

This omits `page` (so the entry is shared) and `editable` (so no editing wrapper is added). It also uses the configured default MIME type. For consistent short-text behavior in a new project, set `CMS_DEFAULT_MIMETYPE=text/plain` (or your CMS's plain-text MIME type) and override it with `text/html` only for rich content.

For page-specific content, include the page explicitly; the directive does not infer it:

```blade
@c(['key' => 'contact.submit', 'page' => $page, 'default' => 'Send message'])
```

If you omit `default`, the key itself is displayed when no translation exists, which is usually less useful than providing fallback wording.

## Short text and HTML

For headings, labels, buttons, and other plain strings:

```blade
<h1>
    @c([
        'key' => 'home.hero.title',
        'mimetype' => 'text/text',
        'page' => $page,
        'default' => 'A clear, useful heading',
    ])
</h1>
```

For a CMS-managed fragment that intentionally contains HTML, use the HTML MIME type:

```blade
<div>
    @c([
        'key' => 'home.intro',
        'mimetype' => 'text/html',
        'page' => $page,
        'default' => '<p>Introductory copy with <strong>emphasis</strong>.</p>',
    ])
</div>
```

HTML content is rendered as markup, not escaped text. Only use trusted CMS content or sanitize it according to your application's security requirements. Keep plain text in text tags, and be especially careful when placing translated values in HTML attributes.

## Page-specific and shared content

Pass `page` when a translation belongs to one page:

```blade
@c([
    'key' => 'contact.submit',
    'mimetype' => 'text/text',
    'page' => $page,
    'default' => 'Send message',
])
```

Omit `page` for a shared label that can be reused site-wide:

```blade
@c([
    'key' => 'common.continue',
    'mimetype' => 'text/text',
    'default' => 'Continue',
])
```

The package also supports dynamic keys and defaults, which is useful in loops. Keep the key stable and unique for each item:

```blade
@foreach ($applications as $application)
    <h2>
        @c([
            'key' => 'home.industries.' . $application['key'] . '.title',
            'mimetype' => 'text/text',
            'page' => $page,
            'default' => $application['title'],
        ])
    </h2>
@endforeach
```

## Language and package setup in another Laravel app

To use this exact `@c` syntax in another project:

1. Add the package from its VCS repository if it is not available from your configured Composer repositories. This project uses:

   ```json
   {
       "repositories": {
           "cms": {
               "type": "vcs",
               "url": "https://github.com/khessels/cms.git"
           }
       },
       "require": {
           "khessels/cms": "dev-master"
       }
   }
   ```

   Check for a release compatible with your Laravel/PHP versions before copying the version constraint. The installed package currently requires PHP `^8.4` and `illuminate/support` `^13.0`.
2. Let Laravel package discovery load the package providers (or register them manually if discovery is disabled). The package provider registers the `@c` Blade directive.
3. Render the views through the package's `language` middleware (normally alongside Laravel's `web` middleware). It establishes the current locale, shares `$page` and `$language` with views, and loads the localized CMS content used by the directive.
4. Configure the supported locales and ensure your language selector or locale middleware selects one of them. A locale switch must update the locale/session before the view is rendered.
5. Add tags to your Blade templates and create matching localized records in the CMS. The `default` keeps the page usable when a translation has not yet been entered.

This project sets the supported locales through `CMS_LOCALES_ENABLED` and uses named routes as `$page`. Those are project conventions, not universal Laravel behavior. The CMS package's configuration and backend are required for the exact tag to retrieve managed content.

If you do not want that CMS dependency, use Laravel's built-in translation files and `__('messages.key')` / `@lang('messages.key')` instead, or implement an equivalent directive backed by your own translation store. Copying `@c(...)` into a plain Laravel app without registering the directive and providing its content/locale lookup will not work.

## Editing behavior and MIME types

In this project, most tags omit `editable`; they simply render the CMS value or fallback. Set `editable => true` only when you specifically want CMS in-page editing support. The package's editing wrapper behavior depends on both a saved CMS tag and its MIME type; its implementation recognizes `text/plain` and `text/html` for wrappers. This codebase also uses `text/text` for ordinary strings, so verify your CMS's MIME conventions if you need the inline editor to recognize those strings.

## Practical conventions

- Use a distinct key for each independently translated string; avoid reusing one key for unrelated text.
- Keep keys stable when wording changes so existing translations remain associated with the content.
- Supply a readable default in the source language. It is both the missing-translation fallback and documentation for translators.
- Choose `text/html` only when markup is intentionally part of the translated value.
- Use `@c` for CMS-managed site content. Use Laravel's standard translation helpers for ordinary application/interface translations unless you specifically want those managed through this CMS.
