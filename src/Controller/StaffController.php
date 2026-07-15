<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Staff Controller
 *
 * @property \App\Model\Table\StaffTable $Staff
 */
class StaffController extends AppController
{
    /**
     * Login method
     *
     * @return \Cake\Http\Response|null|void
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);

        if ($this->request->is('post')) {
            $username = trim((string)$this->request->getData('username'));
            $password = (string)$this->request->getData('password');
            $staffEntity = $this->Staff->find()
                ->where(['username' => $username])
                ->first();

            if ($staffEntity) {
                $storedPassword = (string)$staffEntity->password;
                $passwordInfo = password_get_info($storedPassword);
                $isHashed = (int)($passwordInfo['algo'] ?? 0) !== 0;
                $passwordMatches = ($isHashed && password_verify($password, $storedPassword))
                    || (!$isHashed && hash_equals($storedPassword, $password));
                $isActive = strtolower((string)$staffEntity->status) === 'active';

                if ($passwordMatches && $isActive) {
                    $this->request->getSession()->write('Auth.Staff', [
                        'staff_id' => $staffEntity->staff_id,
                        'username' => $staffEntity->username,
                        'full_name' => $staffEntity->full_name,
                        'role' => $staffEntity->role,
                        'status' => $staffEntity->status,
                    ]);
                    $this->Flash->success(__('Access granted. Welcome back, {0}.', $staffEntity->full_name));

                    return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
                }
            }

            $this->Flash->error(__('Invalid credentials or inactive staff account.'));
        }
    }

    /**
     * Public staff onboarding method.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function register()
    {
        $staffEntity = $this->Staff->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
                $this->Flash->error(__('Password confirmation does not match.'));
            } else {
                $data['role'] = 'Staff';
                $data['status'] = 'Active';
                $data['created_at'] = date('Y-m-d H:i:s');
                unset($data['confirm_password'], $data['email']);

                $staffEntity = $this->Staff->patchEntity($staffEntity, $data);

                if ($this->Staff->save($staffEntity)) {
                    $this->Flash->success(__('Staff profile created. You can now access the control terminal.'));

                    return $this->redirect(['action' => 'login']);
                }

                $this->Flash->error(__('The staff profile could not be created. Please review the form.'));
            }
        }

        $this->set(compact('staffEntity'));
    }

    /**
     * Logout method
     *
     * @return \Cake\Http\Response|null
     */
    public function logout()
    {
        $this->request->getSession()->delete('Auth.Staff');
        $this->Flash->success(__('Session terminated.'));

        return $this->redirect(['action' => 'login']);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Staff->find();
        $staff = $this->paginate($query);

        $this->set(compact('staff'));
    }

    /**
     * View method
     *
     * @param string|null $id Staff id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $staffEntity = $this->Staff->get($id, contain: []);
        $this->set(compact('staffEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $staffEntity = $this->Staff->newEmptyEntity();
        if ($this->request->is('post')) {
            $staffEntity = $this->Staff->patchEntity($staffEntity, $this->request->getData());
            if ($this->Staff->save($staffEntity)) {
                $this->Flash->success(__('The staff has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The staff could not be saved. Please, try again.'));
        }
        $this->set(compact('staffEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Staff id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $staffEntity = $this->Staff->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (($data['password'] ?? '') === '') {
                unset($data['password']);
            }

            $staffEntity = $this->Staff->patchEntity($staffEntity, $data);
            if ($this->Staff->save($staffEntity)) {
                $this->Flash->success(__('The staff has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The staff could not be saved. Please, try again.'));
        }
        $this->set(compact('staffEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Staff id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $staffEntity = $this->Staff->get($id);
        if ($this->Staff->delete($staffEntity)) {
            $this->Flash->success(__('The staff has been deleted.'));
        } else {
            $this->Flash->error(__('The staff could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
