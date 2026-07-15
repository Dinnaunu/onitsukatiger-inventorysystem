<?php
declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\UploadedFileInterface;
use Throwable;

/**
 * Product Controller
 *
 * @property \App\Model\Table\ProductTable $Product
 */
class ProductController extends AppController
{
    private const PRODUCT_IMAGE_DIR = 'products';
    private const PRODUCT_IMAGE_MAX_BYTES = 5242880;
    private const PRODUCT_IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    private const PRODUCT_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Product->find()
            ->contain(['Categories']);
        $product = $this->paginate($query);

        $this->set(compact('product'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productEntity = $this->Product->get($id, contain: ['Categories']);
        $transactionsTable = $this->fetchTable('InventoryTransaction');
        $transactionHistory = $transactionsTable->find()
            ->contain(['Suppliers', 'Staffs'])
            ->where(['InventoryTransaction.product_id' => $id])
            ->orderBy(['InventoryTransaction.transaction_date' => 'DESC', 'InventoryTransaction.transaction_id' => 'DESC'])
            ->all()
            ->toList();
        $primarySupplier = null;

        foreach ($transactionHistory as $transaction) {
            if ($transaction->hasValue('supplier')) {
                $primarySupplier = $transaction->supplier;
                break;
            }
        }

        $this->set(compact('productEntity', 'transactionHistory', 'primarySupplier'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productEntity = $this->Product->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $imagePath = $this->handleProductImageUpload($data['image_upload'] ?? null);
            unset($data['image_upload']);

            if ($imagePath === false) {
                $categories = $this->Product->Categories->find('list', limit: 200)->all();
                $this->set(compact('productEntity', 'categories'));

                return;
            }

            if (is_string($imagePath)) {
                $data['image_path'] = $imagePath;
            }

            $productEntity = $this->Product->patchEntity($productEntity, $data);
            if ($this->Product->save($productEntity)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $categories = $this->Product->Categories->find('list', limit: 200)->all();
        $this->set(compact('productEntity', 'categories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productEntity = $this->Product->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $oldImagePath = $productEntity->image_path;
            $imagePath = $this->handleProductImageUpload($data['image_upload'] ?? null);
            unset($data['image_upload']);

            if ($imagePath === false) {
                $categories = $this->Product->Categories->find('list', limit: 200)->all();
                $this->set(compact('productEntity', 'categories'));

                return;
            }

            if (is_string($imagePath)) {
                $data['image_path'] = $imagePath;
            }

            $productEntity = $this->Product->patchEntity($productEntity, $data);
            if ($this->Product->save($productEntity)) {
                if (is_string($imagePath) && $oldImagePath !== $imagePath) {
                    $this->deleteProductImageFile($oldImagePath);
                }
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $categories = $this->Product->Categories->find('list', limit: 200)->all();
        $this->set(compact('productEntity', 'categories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productEntity = $this->Product->get($id);
        if ($this->Product->delete($productEntity)) {
            $this->deleteProductImageFile($productEntity->image_path);
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Validate and persist a product image upload.
     *
     * @param mixed $uploadedFile Uploaded file instance from FormHelper.
     * @return string|false|null Relative path under webroot/img, false on invalid upload, null when no file was selected.
     */
    private function handleProductImageUpload(mixed $uploadedFile): string|false|null
    {
        if (!$uploadedFile instanceof UploadedFileInterface || $uploadedFile->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($uploadedFile->getError() !== UPLOAD_ERR_OK) {
            $this->Flash->error(__('The product image upload failed. Please try again.'));

            return false;
        }

        if ($uploadedFile->getSize() > self::PRODUCT_IMAGE_MAX_BYTES) {
            $this->Flash->error(__('Product images must be 5MB or smaller.'));

            return false;
        }

        $clientFilename = (string)$uploadedFile->getClientFilename();
        $extension = strtolower(pathinfo($clientFilename, PATHINFO_EXTENSION));
        $streamUri = $uploadedFile->getStream()->getMetadata('uri');
        $mediaType = is_string($streamUri) && is_file($streamUri)
            ? strtolower((string)mime_content_type($streamUri))
            : strtolower((string)$uploadedFile->getClientMediaType());
        $allowedExtension = self::PRODUCT_IMAGE_TYPES[$mediaType] ?? null;

        if ($allowedExtension === null || !in_array($extension, self::PRODUCT_IMAGE_EXTENSIONS, true)) {
            $this->Flash->error(__('Only JPG, PNG, WebP, and GIF product images are allowed.'));

            return false;
        }

        $extension = $extension === 'jpeg' ? 'jpg' : $allowedExtension;
        $uploadDir = WWW_ROOT . 'img' . DS . self::PRODUCT_IMAGE_DIR;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'product-' . bin2hex(random_bytes(12)) . '.' . $extension;
        $targetPath = $uploadDir . DS . $filename;

        try {
            $uploadedFile->moveTo($targetPath);
        } catch (Throwable) {
            $this->Flash->error(__('The product image could not be stored. Please try again.'));

            return false;
        }

        return self::PRODUCT_IMAGE_DIR . '/' . $filename;
    }

    /**
     * Remove a previously uploaded product image if it belongs to the product image directory.
     *
     * @param string|null $imagePath Relative image path.
     * @return void
     */
    private function deleteProductImageFile(?string $imagePath): void
    {
        if (!$imagePath || !str_starts_with($imagePath, self::PRODUCT_IMAGE_DIR . '/')) {
            return;
        }

        $fullPath = WWW_ROOT . 'img' . DS . str_replace('/', DS, $imagePath);
        $uploadRoot = realpath(WWW_ROOT . 'img' . DS . self::PRODUCT_IMAGE_DIR);
        $resolvedPath = realpath($fullPath);

        if ($uploadRoot && $resolvedPath && str_starts_with($resolvedPath, $uploadRoot) && is_file($resolvedPath)) {
            unlink($resolvedPath);
        }
    }
}
