<section class="content-header">
  <h1>
    Reviews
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
            <dd><?= $review->has('user') ? $this->Html->link($review->user->email, ['controller' => 'Users', 'action' => 'view', $review->user->id]) : '' ?></dd>
            <dt scope="row"><?= __('Order') ?></dt>
            <dd><?= $review->has('order') ? $this->Html->link($review->order->id, ['controller' => 'Orders', 'action' => 'view', $review->order->id]) : '' ?></dd>
            <dt scope="row"><?= __('Id') ?></dt>
            <dd><?= $this->Number->format($review->id) ?></dd>
            <dt scope="row"><?= __('Rating') ?></dt>
            <dd><?= $this->Number->format($review->rating) ?></dd>
            <dt scope="row"><?= __('Review') ?></dt>
            <dd><?= $this->Text->autoParagraph(h($review->review)); ?></dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</section>