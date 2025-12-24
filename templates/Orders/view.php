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
                        <dt scope="row"><?= __('User') ?></dt>
                        <dd><?= $order->has('user') ? $this->Html->link($order->user->email, ['controller' => 'Users', 'action' => 'view', $order->user->id]) : '' ?></dd>
                        <dt scope="row"><?= __('Id') ?></dt>
                        <dd><?= $this->Number->format($order->id) ?></dd>
                        <dt scope="row"><?= __('Restaurant_Id') ?></dt>
                        <dd><?= $this->Number->format($order->restaurant_id) ?></dd>
                        <dt scope="row"><?= __('Total') ?></dt>
                        <dd><?= $this->Number->format($order->total) ?></dd>
                        <dt scope="row"><?= __('Order Date') ?></dt>
                        <dd><?= h($order->order_date) ?></dd>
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
                    <h3 class="box-title"><?= __('Reviews') ?></h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php if (!empty($order->reviews)) : ?>
                        <table class="table table-hover">
                            <tr>
                                <th><?= __('Id') ?></th>
                                <th><?= __('User Id') ?></th>
                                <th><?= __('Order Id') ?></th>
                                <th><?= __('Review') ?></th>
                                <th><?= __('Rating') ?></th>
                                <th class="actions text-center"><?= __('Actions') ?></th>
                            </tr>
                            <?php foreach ($order->reviews as $reviews) : ?>
                                <tr>
                                    <td><?= h($reviews->id) ?></td>
                                    <td><?= h($reviews->user_id) ?></td>
                                    <td><?= h($reviews->order_id) ?></td>
                                    <td><?= h($reviews->review) ?></td>
                                    <td><?= h($reviews->rating) ?></td>
                                    <td class="actions text-center">
                                        <?= $this->Html->link(__('View'), ['action' => 'view', $reviews->id], ['class' => 'btn btn-info btn-xs']) ?>
                                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $reviews->id], ['class' => 'btn btn-warning btn-xs']) ?>
                                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $reviews->id], ['confirm' => __('Are you sure you want to delete # {0}?', $reviews->id), 'class' => 'btn btn-danger btn-xs']) ?>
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