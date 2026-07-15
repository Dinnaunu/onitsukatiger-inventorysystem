<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Supplier Controller
 *
 * @property \App\Model\Table\SupplierTable $Supplier
 */
class SupplierController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Supplier->find();
        $supplier = $this->paginate($query);

        $this->set(compact('supplier'));
    }

    /**
     * View method
     *
     * @param string|null $id Supplier id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $supplierEntity = $this->Supplier->get($id, contain: []);
        $this->set(compact('supplierEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $supplierEntity = $this->Supplier->newEmptyEntity();
        if ($this->request->is('post')) {
            $supplierEntity = $this->Supplier->patchEntity($supplierEntity, $this->request->getData());
            if ($this->Supplier->save($supplierEntity)) {
                $this->Flash->success(__('The supplier has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supplier could not be saved. Please, try again.'));
        }
        $this->set(compact('supplierEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Supplier id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $supplierEntity = $this->Supplier->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $supplierEntity = $this->Supplier->patchEntity($supplierEntity, $this->request->getData());
            if ($this->Supplier->save($supplierEntity)) {
                $this->Flash->success(__('The supplier has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supplier could not be saved. Please, try again.'));
        }
        $this->set(compact('supplierEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Supplier id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $supplierEntity = $this->Supplier->get($id);
        if ($this->Supplier->delete($supplierEntity)) {
            $this->Flash->success(__('The supplier has been deleted.'));
        } else {
            $this->Flash->error(__('The supplier could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
