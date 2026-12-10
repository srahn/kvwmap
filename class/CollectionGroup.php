<?php
##########################
# Klasse CollectionGroup #
##########################
class CollectionGroup extends PgObject {
	static $schema = 'kvwmap';
	static $tableName = 'collection_groups';

	function __construct($gui) {
		parent::__construct($gui, CollectionGroup::$schema, CollectionGroup::$tableName);
		$this->select = "*";
		$this->from = CollectionGroup::$schema . '.' . CollectionGroup::$tableName;
		$this->where = "";
	}

	/**
	 * Function find collection group with $id in database
	 * If no collection group has been found, it returns success = false
	 * @param GUI $gui
	 * @param int $id
	 * @return array with success = true and collection group or success = false and error message
	 */
	public static	function find_by_id($gui, $id) {
		$collection_group = new CollectionGroup($gui);
		$result = $collection_group->find_by('id', $id, '=', true);
		if (!$result['success']) {
			return $result;
		}
		$collection_group = $result['feature'];
		if ($collection_group->get_id() == '') {
			return array(
				'success' => false,
				'msg' => 'Collection Group mit id ' . $id . ' nicht gefunden.'
			);
		}
		return array(
			'success' => true,
			'collection_group' => $collection_group
		);
	}
}
?>