# Items Requiring Approval (Behavior / Controller / Model Changes)

Per the behavior-preservation contract, controllers, models, and RBAC rules were NOT modified during the UI/structural redesign. The following pre-existing issues were discovered during the Step 0 smoke test and require explicit approval to fix:

1. **`modules/fees/controllers/PaymentController.php` (`actionAdjustments`, `actionRefunds`)**
   - Error: `Class "app\modules\fees\controllers\ActiveDataProvider" not found` (missing `use yii\data\ActiveDataProvider;` import).
   - Impact: `/fees/payment/adjustments` and `/fees/payment/refunds` throw a fatal error when accessed.

2. **`modules/fees/models/FeeStructureSearch.php` / `modules/fees/views/setup/structures.php`**
   - Error: `UnknownMethodException: Calling unknown method: app\modules\fees\models\FeeStructureSearch::modelOptions()`.
   - Impact: `/fees/setup/structures` throws an exception when rendering.
