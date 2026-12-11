<?php
require_once __DIR__ . '/includes/header.php';

$userId = getCurrentUserId();
$dbItems = [];
$recentOrders = [];
if ($userId) {
    $stmt = $pdo->prepare("SELECT * FROM shopping_list WHERE user_id = ? ORDER BY is_checked ASC, id DESC");
    $stmt->execute([$userId]);
    $dbItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $ordStmt = $pdo->prepare("SELECT * FROM grocery_orders WHERE user_id = ? ORDER BY id DESC LIMIT 5");
    $ordStmt->execute([$userId]);
    $recentOrders = $ordStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="padding-top: 36px; padding-bottom: 70px; max-width: 900px;">
    <!-- Shopping List Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                <h1 style="font-size: 2.3rem; margin: 0;"><?= t('shopping_list_title') ?></h1>
            </div>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                <?= t('shopping_list_sub') ?>
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" id="openQuickShopBtn" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #FF6B35, #E11D48); border: none; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25);">
                <?= getSvgIcon('cart') ?> <?= t('qs_btn') ?>
            </button>
            <button type="button" id="shareWhatsAppBtn" class="btn btn-primary btn-sm" style="background: #25D366; border-color: #25D366; color: #fff;">
                WhatsApp
            </button>
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <?= getSvgIcon('printer') ?> <?= t('print_plan') ?>
            </button>
            <button type="button" id="clearAllBtn" class="btn btn-secondary btn-sm" style="color: #EF4444;">
                <?= t('clear_all') ?>
            </button>
        </div>
    </div>

    <!-- Quick Add Input Bar -->
    <div class="shopping-add-card">
        <form id="addCustomItemForm" style="display: flex; gap: 10px; width: 100%;">
            <input type="text" id="customItemInput" placeholder="<?= e(t('add_item_placeholder')) ?>" class="form-control" required style="flex: 1;">
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;">+ <?= t('add_item_btn') ?></button>
        </form>
    </div>

    <!-- Items Container -->
    <div class="shopping-list-card">
        <div class="shopping-list-header">
            <span style="font-weight: 700; color: var(--text-primary); font-size: 1.05rem;"><?= t('shopping_list_title') ?></span>
            <span id="itemsSummary" style="font-size: 0.85rem; color: var(--text-muted);"><?= t('shopping_items_zero') ?></span>
        </div>

        <ul id="shoppingListUl" class="shopping-items-list">
            <!-- Rendered dynamically from localStorage & DB -->
        </ul>

        <div id="emptyShoppingState" style="text-align: center; padding: 50px 20px; display: none;">
            <div style="width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 50%; background: var(--bg-subtle, #F1F5F9); display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><?= getSvgIcon('cart') ?></div>
            <h3 style="font-size: 1.25rem; margin-bottom: 6px;"><?= t('shopping_list_title') ?></h3>
            <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.92rem;">
                <?= t('shopping_list_sub') ?>
            </p>
            <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-primary btn-sm"><?= t('view_all_recipes') ?></a>
        </div>
    </div>

    <!-- Recent Quick Orders Section -->
    <div id="recentOrdersSection" style="margin-top: 32px; display: none;">
        <h3 style="font-size: 1.2rem; margin-bottom: 14px; color: var(--text-primary);">📦 <?= t('qs_recent_orders') ?></h3>
        <div id="recentOrdersList" style="display: grid; gap: 12px;"></div>
    </div>
</div>

<!-- Quick Shopping Checkout Modal -->
<div id="quickShopModal" class="cook-mode-modal" style="display: none;" role="dialog" aria-modal="true">
    <div class="cook-mode-content" style="max-width: 820px; width: 95%; max-height: 90vh; overflow-y: auto; padding: 28px; border-radius: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
            <div>
                <h3 style="margin: 0; font-size: 1.35rem; color: var(--text-primary);">🛒 <?= t('qs_modal_title') ?></h3>
                <span style="display: inline-block; margin-top: 4px; font-size: 0.78rem; font-weight: 600; color: #10B981; background: rgba(16, 185, 129, 0.12); padding: 2px 10px; border-radius: 20px;">
                    ⚡ <?= t('qs_eta_badge') ?>
                </span>
            </div>
            <button type="button" id="closeQuickShopBtn" class="btn btn-secondary btn-sm">✕</button>
        </div>

        <!-- Checkout Form View -->
        <div id="qsCheckoutView" style="display: grid; grid-template-columns: 1fr 1.15fr; gap: 24px;">
            <!-- Left: Basket Summary -->
            <div style="background: var(--bg-subtle, rgba(0,0,0,0.03)); border: 1px solid var(--border-color); border-radius: 14px; padding: 18px; display: flex; flex-direction: column;">
                <h4 style="font-size: 1rem; margin: 0 0 12px; color: var(--text-primary);"><?= t('qs_items_to_order') ?> (<span id="qsBasketCount">0</span>)</h4>
                <div id="qsBasketItems" style="flex: 1; max-height: 280px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px; padding-right: 4px;"></div>

                <div style="border-top: 1px dashed var(--border-color); padding-top: 12px; font-size: 0.9rem; display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; justify-content: space-between; color: var(--text-secondary);">
                        <span><?= t('qs_subtotal') ?></span>
                        <strong id="qsSubtotal">₹0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: var(--text-secondary);">
                        <span><?= t('qs_delivery_fee') ?></span>
                        <strong id="qsDeliveryFee">₹29</strong>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?= t('qs_free_hint') ?></div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.1rem; color: var(--text-primary); border-top: 1px solid var(--border-color); padding-top: 8px; margin-top: 4px;">
                        <strong><?= t('qs_total') ?></strong>
                        <strong id="qsTotal" style="color: var(--primary);">₹0</strong>
                    </div>
                </div>
            </div>

            <!-- Right: Address & Payment Form -->
            <form id="quickShopForm">
                <h4 style="font-size: 1rem; margin: 0 0 12px; color: var(--text-primary);"><?= t('qs_delivery_details') ?></h4>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_full_name') ?></label>
                        <input type="text" id="qsName" class="form-control" value="<?= e($_SESSION['user_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_phone') ?></label>
                        <input type="tel" id="qsPhone" class="form-control" placeholder="9876543210" maxlength="15" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_address') ?></label>
                    <textarea id="qsAddress" class="form-control" rows="2" required></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_city') ?></label>
                        <input type="text" id="qsCity" class="form-control" placeholder="e.g. Ahmedabad" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_pincode') ?></label>
                        <input type="text" id="qsPincode" class="form-control" placeholder="380001" maxlength="10" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_note') ?></label>
                    <input type="text" id="qsNote" class="form-control" placeholder="e.g. Call on arrival">
                </div>

                <h4 style="font-size: 1rem; margin: 14px 0 10px; color: var(--text-primary);"><?= t('qs_payment_method') ?></h4>
                <div style="display: grid; gap: 8px; margin-bottom: 12px;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 10px; cursor: pointer; font-size: 0.9rem;">
                        <input type="radio" name="qs_payment" value="cod" checked> 💵 <?= t('qs_pay_cod') ?>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 10px; cursor: pointer; font-size: 0.9rem;">
                        <input type="radio" name="qs_payment" value="upi"> 📱 <?= t('qs_pay_upi') ?>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 10px; cursor: pointer; font-size: 0.9rem;">
                        <input type="radio" name="qs_payment" value="card"> 💳 <?= t('qs_pay_card') ?>
                    </label>
                </div>

                <div id="qsUpiBox" class="form-group" style="display: none; margin-bottom: 12px;">
                    <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_upi_id') ?></label>
                    <input type="text" id="qsUpiId" class="form-control" placeholder="yourname@okaxis">
                </div>

                <div id="qsCardBox" style="display: none; margin-bottom: 12px; gap: 10px;">
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="form-label" style="font-size: 0.84rem;"><?= t('qs_card_num') ?></label>
                        <input type="text" id="qsCardNum" class="form-control" placeholder="4532 •••• •••• 1234" maxlength="19">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <input type="text" id="qsCardExp" class="form-control" placeholder="MM/YY" maxlength="5">
                        <input type="password" id="qsCardCvv" class="form-control" placeholder="CVV" maxlength="4">
                    </div>
                </div>

                <button type="submit" id="placeQuickOrderBtn" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 6px; background: linear-gradient(135deg, #FF6B35, #E11D48); border: none;">
                    <?= t('qs_place_order') ?>
                </button>
            </form>
        </div>

        <!-- Order Confirmed View -->
        <div id="qsSuccessView" style="display: none; text-align: center; padding: 20px 10px;">
            <div style="width: 64px; height: 64px; margin: 0 auto 14px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 2rem;">✓</div>
            <h3 style="font-size: 1.5rem; margin: 0 0 6px; color: var(--text-primary);"><?= t('qs_order_confirmed') ?></h3>
            <p style="color: var(--text-muted); margin-bottom: 20px;"><?= t('qs_order_confirmed_sub') ?></p>
            <div id="qsReceiptDetails" style="text-align: left; max-width: 480px; margin: 0 auto 22px; background: var(--bg-subtle, rgba(0,0,0,0.03)); border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; font-size: 0.9rem;"></div>
            <button type="button" id="qsDoneBtn" class="btn btn-primary">OK</button>
        </div>
    </div>
</div>

<script>
window.DB_SHOPPING_ITEMS = <?= json_encode($dbItems) ?>;
window.DB_RECENT_ORDERS = <?= json_encode($recentOrders) ?>;
window.CURRENT_LANG = <?= json_encode(getCurrentLang()) ?>;
window.SHOPPING_I18N = {
    itemsZero: <?= json_encode(t('shopping_items_zero')) ?>,
    remainingTotal: <?= json_encode(t('shopping_remaining_total')) ?>,
    itemAdded: <?= json_encode(t('shopping_item_added')) ?>,
    confirmClear: <?= json_encode(t('shopping_confirm_clear')) ?>,
    cleared: <?= json_encode(t('shopping_cleared')) ?>,
    noRemaining: <?= json_encode(t('shopping_no_remaining')) ?>,
    removeItem: <?= json_encode(t('shopping_remove_item')) ?>,
    freeText: <?= json_encode(t('qs_free')) ?>,
    noItemsOrder: <?= json_encode(t('qs_err_items')) ?>
};
</script>
<script src="<?= SITE_URL ?>/assets/js/shopping-list.js?v=<?= time() ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
