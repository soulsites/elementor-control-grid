# Premium-only code

Any file placed inside this `premium-only/` folder is automatically stripped
out of the package that gets deployed as the **free** version (see
`bin/build.sh`), and is only included in the **Pro** package.

Nothing has been placed here yet — the Free and Pro versions currently ship
identical functionality. Once you decide which features should be Pro-only,
add the corresponding classes/files here and load them conditionally, e.g.:

```php
if ( ecg_fs()->can_use_premium_code() ) {
    require_once __DIR__ . '/premium-only/class-some-pro-feature.php';
}
```

`ecg_fs()->can_use_premium_code()` returns `true` when the site is running
the Pro version AND has a valid license (or is in trial). Use
`ecg_fs()->is__premium_only()` if you want to gate something that should be
available *only* to Pro, regardless of license state at that moment (rare —
usually you want `can_use_premium_code()`).
