# Integration Notes (Basahin muna)

## 1. Assumptions
Sample implementation assumptions:
- Laravel app uses the `web` authentication guard.
- Auth route names: `login`, `logout`.
- Product model: `App\Models\Product`, with `id`, `name`, `price`, and optionally `stock`.
- Order model/table: `App\Models\Order` / `orders`.
- Orders use fields `user_id`, `total`, `status`.
- Admin user role is stored in `users.role` as `admin`.
- Buyer checkout is authenticated.
- `orders` table already exists. If it does not exist, create the full orders table first instead of using the add-columns migration.

**Kung iba ang field names sa database mo, baguhin ang code bago patakbuhin.** Halimbawa, kung `price` ay `amount`, o ang order table mo ay may `buyer_id` sa halip na `user_id`, kailangang itugma ang controller/model.

## 2. Payment methods
- `cod`: Cash on Delivery. Default payment status is `pending`.
- `gcash`: GCash manual transfer. Buyer uploads a receipt/reference; admin checks it manually.
- `bank_transfer`: Bank transfer manual verification. Buyer uploads a receipt/reference; admin checks it manually.

Hindi kasama ang live API integration sa GCash o bank. Para sa live payment processing, kailangan ng official payment provider account, server-side API keys, webhook verification, and provider-specific integration.

## 3. Storage
Payment proof images are stored in the `public` disk under `payment-proofs/`. Run:
`php artisan storage:link`

Never store uploaded files using a user-provided filename. The controller uses Laravel's generated storage path.

## 4. Admin authorization
The example uses a simple `role === 'admin'` check in the controller. In a production project, use middleware/policies and verify your role field and authorization setup.

## 5. Logout / 419 Page Expired
Use a POST form with `@csrf`, not a GET anchor:
```blade
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
```
Your route should be:
```php
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
```
The controller should invalidate the session and regenerate the CSRF token. If 419 remains, check the actual Blade form and session configuration; controller changes alone may not fix a missing CSRF token.

## 6. Suggested order statuses
Use your existing statuses if already defined. This pack uses:
- `pending_payment`
- `paid`
- `processing`
- `shipped`
- `completed`
- `cancelled`

## 7. Commands
```bash
php artisan optimize:clear
php artisan storage:link
php artisan migrate
php artisan route:list
```
