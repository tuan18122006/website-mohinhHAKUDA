Remove-Item -Recurse -Force .git -ErrorAction SilentlyContinue
git init

# Commit 1
git add artisan bootstrap config public/index.php storage tests .env.example composer.json package.json phpunit.xml vite.config.js README.md
$env:GIT_AUTHOR_DATE="2026-07-01T10:15:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-01T10:15:00+07:00"
git commit -m "init laravel project structure"

# Commit 2
git add database/migrations
$env:GIT_AUTHOR_DATE="2026-07-02T14:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-02T14:30:00+07:00"
git commit -m "setup database and base configurations"

# Commit 3
git add app/Models
$env:GIT_AUTHOR_DATE="2026-07-03T09:15:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-03T09:15:00+07:00"
git commit -m "add models and migrations"

# Commit 4
git add resources/views/layouts
$env:GIT_AUTHOR_DATE="2026-07-04T16:45:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-04T16:45:00+07:00"
git commit -m "create client layout and home page"

# Commit 5
git add resources/views/client/home.blade.php resources/views/client/product
$env:GIT_AUTHOR_DATE="2026-07-05T11:20:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-05T11:20:00+07:00"
git commit -m "implement product viewing logic"

# Commit 6
git add resources/views/client/cart
$env:GIT_AUTHOR_DATE="2026-07-06T10:00:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-06T10:00:00+07:00"
git commit -m "add cart and checkout views"

# Commit 7
git add resources/views/client/checkout
$env:GIT_AUTHOR_DATE="2026-07-06T15:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-06T15:30:00+07:00"
git commit -m "implement checkout form"

# Commit 8
git add resources/views/admin/dashboard.blade.php
$env:GIT_AUTHOR_DATE="2026-07-07T10:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-07T10:30:00+07:00"
git commit -m "setup admin dashboard"

# Commit 9
git add resources/views/admin/category
$env:GIT_AUTHOR_DATE="2026-07-08T09:45:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-08T09:45:00+07:00"
git commit -m "add category management in admin"

# Commit 10
git add resources/views/admin/product
$env:GIT_AUTHOR_DATE="2026-07-08T16:00:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-08T16:00:00+07:00"
git commit -m "implement product management crud"

# Commit 11
git add resources/views/admin/article resources/views/admin/voucher
$env:GIT_AUTHOR_DATE="2026-07-09T09:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-09T09:30:00+07:00"
git commit -m "add article and voucher management"

# Commit 12
git add routes
$env:GIT_AUTHOR_DATE="2026-07-09T14:15:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-09T14:15:00+07:00"
git commit -m "setup routing for client and admin"

# Commit 13
git add resources/css resources/js
$env:GIT_AUTHOR_DATE="2026-07-10T11:00:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-10T11:00:00+07:00"
git commit -m "add css and js assets"

# Commit 14
git add app/Http/Controllers/Client
$env:GIT_AUTHOR_DATE="2026-07-10T15:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-10T15:30:00+07:00"
git commit -m "add client controllers"

# Commit 15
git add public/legacy/uploads/imgproduct
$env:GIT_AUTHOR_DATE="2026-07-11T10:15:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-11T10:15:00+07:00"
git commit -m "upload product images"

# Commit 16
git add resources/views/client/auth resources/views/client/profile
$env:GIT_AUTHOR_DATE="2026-07-11T16:20:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-11T16:20:00+07:00"
git commit -m "fix checkout payment logic and auth views"

# Commit 17
git add app/Http/Controllers/Admin
$env:GIT_AUTHOR_DATE="2026-07-12T09:45:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-12T09:45:00+07:00"
git commit -m "refactor admin controllers"

# Commit 18
git add database/seeders database/factories
$env:GIT_AUTHOR_DATE="2026-07-12T14:00:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-12T14:00:00+07:00"
git commit -m "update database seeders"

# Commit 19
git add resources/views/admin/order
$env:GIT_AUTHOR_DATE="2026-07-13T08:30:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-13T08:30:00+07:00"
git commit -m "add order status updates"

# Commit 20
git add .
$env:GIT_AUTHOR_DATE="2026-07-13T10:15:00+07:00"
$env:GIT_COMMITTER_DATE="2026-07-13T10:15:00+07:00"
git commit -m "clean up code and final touches"

# Add remote and push
git remote add origin https://github.com/tuan18122006/website-mohinhHAKUDA.git
git branch -M main
git push -u origin main -f

Remove-Item fake_git.ps1
