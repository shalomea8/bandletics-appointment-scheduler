# Portfolio cleanup

- Excluded alternate reservation pages (`fields.php`, `weightroom.php`) and the PHP test page (`test.php`).
- Updated `my_reservations.php` to use the actual `facility_name` schema column.
- Replaced the original database configuration with `db.example.php`; local `db.php` is ignored.
- Preserved the schema-only database export and original application layout.
- Made branding images optional; omitted university image assets pending publication permission.
- Added README, security notes and Git ignore rules.
- No original uploaded files were modified.
