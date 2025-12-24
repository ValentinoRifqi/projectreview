<ul class="sidebar-menu" data-widget="tree">
  <li class="header">MAIN SIDEBAR</li>
  <li class="treeview">
    <a href="#">
      <i class="fa ion-android-restaurant"></i> <span>Restaurant</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'restaurants', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Restaurant</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'restaurants', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Restaurant</a></li>
    </ul>
  </li>

  <li class="treeview">
    <a href="#">
      <i class="fa fa-user"></i> <span>User</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'users', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data User</a></li>
    </ul>
  </li>

  <li class="treeview">
    <a href="#">
      <i class="fa fa-list-alt"></i> <span>Category</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'categories', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Category</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'categories', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Category</a></li>
    </ul>
  </li>
  
  <li class="treeview">
    <a href="#">
      <i class="fa fa-barcode"></i> <span>Order</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'orders', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Order</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'orders', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Order</a></li>
    </ul>
  </li>

  <li class="treeview">
    <a href="#">
      <i class="fa fa-book"></i> <span>Order Items</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'order_items', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Order Items</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'order_items', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Order Items</a></li>
    </ul>
  </li>

  <li class="treeview">
    <a href="#">
      <i class="fa fa-list"></i> <span>Menu</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'menus', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Menu</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'menus', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Menu</a></li>
    </ul>
  </li>

  <li class="treeview">
    <a href="#">
      <i class="fa fa-pencil"></i> <span>Review</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'reviews', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i>Data Reviews</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'reviews', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i>Tambah Reviews</a></li>
    </ul>
  </li>
</ul>