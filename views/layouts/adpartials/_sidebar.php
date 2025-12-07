<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                <!-- Dashboard -->
                <div class="sb-sidenav-menu-heading">Core</div>
                <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-view-dashboard"></i></div>Dashboard',
                    Url::to(['administrator/dashboard']),
                    ['class' => 'nav-link']
                ) ?>

                <!-- E-commerce Management -->
                <div class="sb-sidenav-menu-heading">E-commerce Management</div>

                <!-- Products -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="false" aria-controls="collapseProducts">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-package-variant-closed"></i></div>
                    Products
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseProducts" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-format-list-bulleted"></i></div>All Products', Url::to(['products/index']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-plus-box"></i></div>Add Product', Url::to(['products/create']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-tag-multiple"></i></div>Categories', Url::to(['category/index']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-briefcase"></i></div>Brands', Url::to(['brand/index']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

               <!-- Orders -->
<a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseOrders" aria-expanded="false" aria-controls="collapseOrders">
    <div class="sb-nav-link-icon"><i class="mdi mdi-cart-outline"></i></div>
    Orders
    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse" id="collapseOrders" data-bs-parent="#sidenavAccordion">
    <nav class="sb-sidenav-menu-nested nav">
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-clipboard-list-outline"></i></div>All Orders', Url::to(['/administrator/order/index']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-timer-sand"></i></div>Pending Orders', Url::to(['/administrator/order/pending']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-cog"></i></div>Processing Orders', Url::to(['/administrator/order/processing']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-truck-delivery-outline"></i></div>Shipped Orders', Url::to(['/administrator/order/shipped']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-package-variant"></i></div>Delivered Orders', Url::to(['/administrator/order/delivered']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-check-circle-outline"></i></div>Completed Orders', Url::to(['/administrator/order/completed']), ['class'=>'nav-link']) ?>
        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-cancel"></i></div>Cancelled Orders', Url::to(['/administrator/order/cancelled']), ['class'=>'nav-link']) ?>
    </nav>
</div>

                <!-- Customers -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCustomers" aria-expanded="false" aria-controls="collapseCustomers">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-account-group-outline"></i></div>
                    Customers
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseCustomers" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-account-multiple-outline"></i></div>All Customers', Url::to(['/administrator/customer/index']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-account-plus-outline"></i></div>Add Customer', Url::to(['/administrator/customer/create']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- Marketing & Promotions -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMarketing" aria-expanded="false" aria-controls="collapseMarketing">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-bullhorn-outline"></i></div>
                    Marketing
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseMarketing" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-sale"></i></div>Coupons', Url::to(['marketing/coupons']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-brightness-percent"></i></div>Discounts', Url::to(['marketing/discounts']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-email-newsletter"></i></div>Newsletters', Url::to(['marketing/newsletters']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- Content Management -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseContent" aria-expanded="false" aria-controls="collapseContent">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-file-document-multiple-outline"></i></div>
                    Content
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseContent" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-file-image-outline"></i></div>Media Library', Url::to(['content/media']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-post-outline"></i></div>Blog Posts', Url::to(['content/blog']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-file-outline"></i></div>Pages', Url::to(['content/pages']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- Analytics & Reports -->
                <div class="sb-sidenav-menu-heading">Analytics & Reports</div>

                <!-- Reports -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseReports" aria-expanded="false" aria-controls="collapseReports">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-chart-line"></i></div>
                    Reports
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseReports" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-chart-bar"></i></div>Sales Report', Url::to(['report/sales']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-chart-areaspline"></i></div>Inventory Report', Url::to(['report/inventory']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-cash-multiple"></i></div>Revenue Report', Url::to(['report/revenue']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-account-group"></i></div>Customer Report', Url::to(['report/customers']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- System Configuration -->
                <div class="sb-sidenav-menu-heading">System Configuration</div>

                <!-- Settings -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="false" aria-controls="collapseSettings">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-cog-outline"></i></div>
                    Settings
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseSettings" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-tune"></i></div>General Settings', Url::to(['settings/general']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-credit-card-outline"></i></div>Payment Methods', Url::to(['settings/payment']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-truck-fast-outline"></i></div>Shipping Methods', Url::to(['settings/shipping']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-bank-transfer"></i></div>Taxes', Url::to(['settings/taxes']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-earth"></i></div>Locales', Url::to(['settings/locales']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- User Management -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                    <div class="sb-nav-link-icon"><i class="mdi mdi-account-key-outline"></i></div>
                    Users & Roles
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseUsers" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-account-multiple-outline"></i></div>All Users', Url::to(['user/index']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-account-plus-outline"></i></div>Add User', Url::to(['user/create']), ['class'=>'nav-link']) ?>
                        <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-shield-account-outline"></i></div>Roles & Permissions', Url::to(['user/roles']), ['class'=>'nav-link']) ?>
                    </nav>
                </div>

                <!-- Help & Support -->
                <div class="sb-sidenav-menu-heading">Help & Support</div>
                <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-book-open-page-variant-outline"></i></div>Documentation',
                    Url::to(['site/documentation']),
                    ['class' => 'nav-link']
                ) ?>
                <?= Html::a('<div class="sb-nav-link-icon"><i class="mdi mdi-lifebuoy"></i></div>Support Tickets',
                    Url::to(['site/support']),
                    ['class' => 'nav-link']
                ) ?>

            </div>
        </div>

        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            <?= Yii::$app->user->identity->username ?? 'Guest' ?>
        </div>
    </nav>
</div>