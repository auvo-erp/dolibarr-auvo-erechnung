<?php
/* Test stub: contacts come from $GLOBALS['lfx_test_contacts'][id]. */
class Contact
{
	public $id = 0;
	public $socid = 0;
	public $lastname = '';
	public $address = '';
	public $zip = '';
	public $town = '';
	public $country_code = '';

	public function __construct($db)
	{
	}

	public function fetch($id)
	{
		$GLOBALS['lfx_test_contact_fetches'] = ($GLOBALS['lfx_test_contact_fetches'] ?? 0) + 1;
		if (empty($GLOBALS['lfx_test_contacts'][$id])) {
			return 0;
		}
		$this->id = $id;
		foreach ($GLOBALS['lfx_test_contacts'][$id] as $k => $v) {
			$this->$k = $v;
		}
		return 1;
	}

	public function getFullName($langs)
	{
		return $this->lastname;
	}
}
