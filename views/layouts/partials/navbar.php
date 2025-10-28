<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>
<div class="container-fluid nav-bar p-0">
    <div class="row gx-0 bg-primary px-5 align-items-center">
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="navbar navbar-light position-relative" style="width: 250px;">
                <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button" data-bs-toggle="collapse" data-bs-target="#allCat">
                    <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                </button>
                <div class="collapse navbar-collapse rounded-bottom" id="allCat">
                    <div class="navbar-nav ms-auto py-0">
                       <ul class="list-unstyled categories-bars">
    <?php foreach (Yii::$app->view->params['categories'] as $cat): ?>
        <li>
            <div class="categories-bars-item d-flex justify-content-between">
                <a href="<?= Url::to(['site/category', 'id' => $cat->id]) ?>">
                    <?= Html::encode($cat->name) ?>
                </a>
                <span>(<?= $cat->product_count ?>)</span>
            </div>
        </li>
    <?php endforeach; ?>
</ul>

                    </div>
                </div>
            </nav>
        </div>
        <div class="col-12 col-lg-9">
            <nav class="navbar navbar-expand-lg navbar-light bg-primary">
                <a href="<?= Url::to(['site/index']) ?>" class="navbar-brand d-block d-lg-none">
                    <h1 class="display-5 text-secondary m-0"><i class="fas fa-shopping-bag text-white me-2"></i>SINC PA</h1>
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars fa-1x"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="<?= Url::to(['site/index']) ?>" class="nav-item nav-link active">Home</a>
                        <a href="<?= Url::to(['site/shop']) ?>" class="nav-item nav-link">Shop</a>
                        <a href="<?= Url::to(['site/single']) ?>" class="nav-item nav-link">Single Page</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="<?= Url::to(['site/bestseller']) ?>" class="dropdown-item">Bestseller</a>
                                <a href="<?= Url::to(['cart/index']) ?>" class="dropdown-item">Cart Page</a>
                                <a href="<?= Url::to(['cart/checkout']) ?>" class="dropdown-item">Checkout</a>
                                <a href="<?= Url::to(['site/404']) ?>" class="dropdown-item">404 Page</a>
                            </div>
                        </div>
                        <a href="<?= Url::to(['site/contact']) ?>" class="nav-item nav-link me-2">Contact</a>
                          <div class="nav-item dropdown d-block d-lg-none mb-3">
    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">All Category</a>
    <div class="dropdown-menu m-0">
        <ul class="list-unstyled categories-bars mb-0">
            <?php foreach (Yii::$app->view->params['categories'] as $cat): ?>
                <li>
                    <div class="categories-bars-item d-flex justify-content-between">
                        <a href="<?= Url::to(['site/category', 'id' => $cat->id]) ?>">
                            <?= Html::encode($cat->name) ?>
                        </a>
                        <span>(<?= $cat->product_count ?>)</span>

                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>


                    </div>
                    <a href="tel:+01234567890" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i class="fa fa-mobile-alt me-2"></i> +0123 456 7890</a>
                </div>
            </nav>
        </div>
    </div>
</div>