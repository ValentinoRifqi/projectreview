<section class="content-header">
    <h1>
        Order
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
                        <dt scope="row"><?= __('Name') ?></dt>
                        <dd><?= h($menu->name) ?></dd>
                        <dt scope="row"><?= __('Description') ?></dt>
                        <dd><?= h($menu->description) ?></dd>
                        <dt scope="row"><?= __('Price') ?></dt>
                        <dd><?= h($menu->photo) ?></dd>
                        <dt scope="row"><?= __('Photo') ?></dt>
                        <dd><?= h($menu->photo) ?></dd>
                        <dt scope="row"><?= __('Id') ?></dt>
                        <dd><?= $this->Number->format($menu->id) ?></dd>
                        <dt scope="row"><?= __('Restaurant Id') ?></dt>
                        <dd><?= $this->Number->format($menu->restaurant_id) ?></dd>
                        <dt scope="row"><?= __('Category Id') ?></dt>
                        <dd><?= $this->Number->format($menu->category_id) ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-solid">
                <div class="box-header with-border">
                    <i class="fa fa-share-alt"></i>
                    <h3 class="box-title"><?= __('Order Items') ?></h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php if (!empty($menu->order_items)) : ?>
                        <table class="table table-hover">
                            <tr>
                                <th><?= __('Id') ?></th>
                                <th><?= __('Order Id') ?></th>
                                <th><?= __('Menu Id') ?></th>
                                <th><?= __('Quantity') ?></th>
                                <th class="actions text-center"><?= __('Actions') ?></th>
                            </tr>
                            <?php foreach ($menu->order_items as $orderItems) : ?>
                                <tr>
                                    <td><?= h($orderItems->id) ?></td>
                                    <td><?= h($orderItems->order_id) ?></td>
                                    <td><?= h($orderItems->menu_id) ?></td>
                                    <td><?= h($orderItems->quantity) ?></td>
                                    <td class="actions text-center">
                                        <?= $this->Html->link(__('View'), ['action' => 'view', $orderItems->id], ['class' => 'btn btn-info btn-xs']) ?>
                                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $orderItems->id], ['class' => 'btn btn-warning btn-xs']) ?>
                                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $orderItems->id], ['confirm' => __('Are you sure you want to delete # {0}?', $orderItems->id), 'class' => 'btn btn-danger btn-xs']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>