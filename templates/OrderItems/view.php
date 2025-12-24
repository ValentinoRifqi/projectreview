<section class="content-header">
    <h1>
        OrderItems
        <small><?php echo __('View'); ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo $this->Url->build(['action' => 'index']); ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-solid">
                <div class="box-header with-border">
                    <i class="fa fa-info"></i>
                    <h3 class="box-title"><?php echo __('Information'); ?></h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <dl class="dl-horizontal">
                        <dt scope="row"><?= __('Order') ?></dt>
                        <dd><?= $orderItem->has('order') ? $this->Html->link($orderItem->order->id, ['controller' => 'Orders', 'action' => 'view', $orderItem->order->id]) : '' ?></dd>
                        <dt scope="row"><?= __('Menu') ?></dt>
                        <dd><?= $orderItem->has('menu') ? $this->Html->link($orderItem->menu->name, ['controller' => 'Menus', 'action' => 'view', $orderItem->menu->id]) : '' ?></dd>
                        <dt scope="row"><?= __('Id') ?></dt>
                        <dd><?= $this->Number->format($orderItem->id) ?></dd>
                        <dt scope="row"><?= __('Quantity') ?></dt>
                        <dd><?= $this->Number->format($orderItem->quantity) ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>