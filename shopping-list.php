<?php
require_once __DIR__ . '/includes/header.php';

$userId = getCurrentUserId();
$dbItems = [];
if ($userId) {
    $stmt = $pdo->prepare("SELECT * FROM shopping_list WHERE user_id = ? ORDER BY is_checked ASC, id DESC");
    $stmt->execute([$userId]);
    $dbItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container" style="padding-top: 36px; padding-bottom: 70px; max-width: 860px;">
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
            <span id="itemsSummary" style="font-size: 0.85rem; color: var(--text-muted);">0 items</span>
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
</div>

<script>
window.DB_SHOPPING_ITEMS = <?= json_encode($dbItems) ?>;
</script>
<script src="<?= SITE_URL ?>/assets/js/shopping-list.js?v=<?= time() ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
