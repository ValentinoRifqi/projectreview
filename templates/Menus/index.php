<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Menu
    <div class="pull-right"><?php echo $this->Html->link(__('New'), ['action' => 'add'], ['class' => 'btn btn-success btn-xs']) ?></div>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"><?php echo __('List'); ?></h3>

          <div class="box-tools">
            <form action="<?php echo $this->Url->build(); ?>" method="POST">
              <div class="input-group input-group-sm" style="width: 150px;">
                <input type="text" name="table_search" class="form-control pull-right" placeholder="<?php echo __('Search'); ?>">
                <div class="input-group-btn">
                  <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive p-20">
          <div class="row">
            <?php foreach ($menus as $menu): ?>
              <div class="col-md-4">
                <!-- Widget: user widget style 1 -->
                <div class="box box-widget widget-user-2">
                  <!-- Add the bg color to the header using any of the bg-* classes -->
                  <div class="widget-user-header bg-yellow">
                    <div class="widget-user-image">
                      <?= $this->Html->image(!empty($menu->photo) ? 'menus/' . $menu->photo : 'awal.png', ['alt' => $menu->photo, 'class' => 'img-circle']) ?>
                    </div>
                    <!-- /.widget-user-image -->
                    <h3 class="widget-user-username"><?= h($menu->name) ?></h3>
                    <h5 class="widget-user-desc">Menu</h5>
                  </div>
                  <div class="box-footer p-20">
                    <ul class="nav nav-stacked">
                      <li>Restoran:<span class="pull-right"><?= h($menu->restaurant_id) ?></span></li>
                      <li>Kategori:<span class="pull-right"><?= h($menu->category_id) ?></span></li>
                      <li>Nama:<span class="pull-right"><?= h($menu->name) ?></span></li>
                      <li>Deskripsi:<span class="pull-right"><?= h($menu->description) ?></span></li>
                      <li>Harga:<span class="pull-right"><?= h($menu->price) ?></span></li>
                    </ul>
                  </div>
                </div>
                <!-- /.widget-user -->
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>