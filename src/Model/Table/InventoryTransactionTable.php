<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * InventoryTransaction Model
 *
 * @property \App\Model\Table\ProductTable&\Cake\ORM\Association\BelongsTo $Products
 * @property \App\Model\Table\StaffTable&\Cake\ORM\Association\BelongsTo $Staffs
 * @property \App\Model\Table\SupplierTable&\Cake\ORM\Association\BelongsTo $Suppliers
 *
 * @method \App\Model\Entity\InventoryTransaction newEmptyEntity()
 * @method \App\Model\Entity\InventoryTransaction newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\InventoryTransaction> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\InventoryTransaction get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\InventoryTransaction findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\InventoryTransaction patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\InventoryTransaction> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\InventoryTransaction|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\InventoryTransaction saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\InventoryTransaction>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InventoryTransaction>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InventoryTransaction>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InventoryTransaction> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InventoryTransaction>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InventoryTransaction>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\InventoryTransaction>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\InventoryTransaction> deleteManyOrFail(iterable $entities, array $options = [])
 */
class InventoryTransactionTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('inventory_transaction');
        $this->setDisplayField('transaction_type');
        $this->setPrimaryKey('transaction_id');

        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'className' => 'Product',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'className' => 'Staff',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Suppliers', [
            'foreignKey' => 'supplier_id',
            'className' => 'Supplier',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('product_id')
            ->notEmptyString('product_id');

        $validator
            ->integer('staff_id')
            ->notEmptyString('staff_id');

        $validator
            ->integer('supplier_id')
            ->allowEmptyString('supplier_id');

        $validator
            ->scalar('transaction_type')
            ->requirePresence('transaction_type', 'create')
            ->notEmptyString('transaction_type');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->dateTime('transaction_date')
            ->allowEmptyDateTime('transaction_date');

        $validator
            ->scalar('remarks')
            ->allowEmptyString('remarks');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);
        $rules->add($rules->existsIn(['staff_id'], 'Staffs'), ['errorField' => 'staff_id']);
        $rules->add($rules->existsIn(['supplier_id'], 'Suppliers'), ['errorField' => 'supplier_id']);

        return $rules;
    }
}
