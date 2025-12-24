<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Menus Controller
 *
 * @property \App\Model\Table\MenusTable $Menus
 * @method \App\Model\Entity\Menu[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class MenusController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Restaurants', 'Categories'],
        ];
        $menus = $this->paginate($this->Menus);

        $this->set(compact('menus'));
    }

    /**
     * View method
     *
     * @param string|null $id Menu id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $menu = $this->Menus->get($id, [
            'contain' => ['Restaurants', 'Categories', 'OrderItems'],
        ]);

        $this->set(compact('menu'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $menu = $this->Menus->newEmptyEntity();

        if ($this->request->is(['patch','post','put'])) {

            $datas = $this->request->getData();
            $photo = $this->request->getData('photo');

            // Kalau ada file diupload
            if ($photo && $photo->getError() === 0) {

                $filetype = $photo->getClientMediaType();

                // VALIDASI BENAR
                if (!in_array($filetype, ['image/jpeg','image/png','image/jpg','image/gif'])) {
                    $this->Flash->error(__('File harus berupa gambar JPG, PNG, atau GIF.'));
                    return $this->redirect(['action' => 'add']);
                }

                $filename = $photo->getClientFilename();
                $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                $tempName = str_replace(" ", "-", $datas['name']);
                $filename = "menu_" . strtolower($tempName) . "_" . time() . '.' . $extension;

                $targetPath = WWW_ROOT . 'img' . DS . 'menus' . DS . $filename;

                $photo->moveTo($targetPath);
                $datas['photo'] = $filename;
            }

            $menu = $this->Menus->patchEntity($menu, $datas);
            if ($this->Menus->save($menu)) {
                $this->Flash->success(__('The {0} has been saved.', 'Menu'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Menu'));
        }
        $restaurants = $this->Menus->Restaurants->find('list', ['limit' => 200]);
        $categories = $this->Menus->Categories->find('list', ['limit' => 200]);
        $this->set(compact('menu', 'restaurants', 'categories'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Menu id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $menu = $this->Menus->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $datas = $this->request->getData();
            $photo = $this->request->getData('photo');
            if ($photo->getError() == 0) {
                $filetype = $photo->getClientMediaType();
                if (!in_array($filetype, ['image/jpeg', 'image/png', 'image/jpg'])) {
                    $this->Flash->error(__('File yang harus diupload harus berupa gambar dengan format jpg, jpeg, atau png.'));
                    return $this->redirect(['action' => 'add']);
                }
                $filename = $photo->getClientFilename();
                $extension = explode(".", $filename)[1];
                $tempName = str_replace(" ", "-", $datas['name']);
                $filename = "menu_" . strtolower($tempName) . time() . "." . $extension;
                $targetPath = WWW_ROOT . 'img' . DS . 'menus' . DS . $filename;
                if ($filename) {
                    unlink(WWW_ROOT . 'img' . DS . 'menus' . DS . $menu->photo);
                    $photo->moveTo($targetPath);
                    $datas['photo'] = $filename;
                }
            }
            $menu = $this->Menus->patchEntity($menu, $datas);
            if ($this->Menus->save($menu)) {
                $this->Flash->success(__('The {0} has been saved.', 'Menu'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Menu'));
        }
        $restaurants = $this->Menus->Restaurants->find('list', ['limit' => 200]);
        $categories = $this->Menus->Categories->find('list', ['limit' => 200]);
        $this->set(compact('menu', 'restaurants', 'categories'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Menu id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $menu = $this->Menus->get($id);
        if ($this->Menus->delete($menu)) {
            $this->Flash->success(__('The {0} has been deleted.', 'Menu'));
        } else {
            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Menu'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
