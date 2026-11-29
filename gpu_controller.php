<?php

/**
 * GPU module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Gpu_controller extends Module_controller
{

	/*** Protect methods with auth! ****/
	function __construct()
	{
		// Store module path
		$this->module_path = dirname(__FILE__);
	}

	/**
	 * Default method
	 * @author tuxudo
	 *
	 **/
	function index()
	{
		echo "You've loaded the gpu module!";
	}

	/**
     * Get GPU models for widget
     *
     * @return void
     * @author tuxudo
     **/
     public function get_gpu_models()
     {
        $obj = new View();

        if (! $this->authorized()) {
            $obj->view('json', array('msg' => array('error' => 'Not authenticated')));
            return;
        }

        $gpu = new Gpu_model;
        $obj->view('json', array('msg' => $gpu->get_gpu_models()));
     }

	/**
	 * Grouped counts for bargraph widgets
	 *
	 * @param string $column
	 **/
	public function get_list($column = '')
	{
		$column = preg_replace("/[^A-Za-z0-9_]+/", '', $column);
		$allowed = array('vendor', 'num_cores', 'metal_version', 'neural_engine_cores', 'model', 'metal_family');

		if (! $this->authorized() || $column === '' || ! in_array($column, $allowed, true)) {
			jsonView(array());
			return;
		}

		$numeric = in_array($column, array('num_cores', 'neural_engine_cores'), true);
		$filter = get_machine_group_filter('AND');
		if ($numeric) {
			// Sort core counts by the core value itself (ascending)
			$order = ($column === 'num_cores') ? "ORDER BY `$column` DESC" : 'ORDER BY count DESC';
			$sql = "SELECT `$column` AS label, COUNT(*) AS count
					FROM gpu
					LEFT JOIN reportdata USING (serial_number)
					WHERE `$column` IS NOT NULL AND `$column` > 0
					$filter
					GROUP BY `$column`
					$order";
		} else {
			$sql = "SELECT `$column` AS label, COUNT(*) AS count
					FROM gpu
					LEFT JOIN reportdata USING (serial_number)
					WHERE `$column` IS NOT NULL AND `$column` <> ''
					$filter
					GROUP BY `$column`
					ORDER BY count DESC";
		}

		$out = array();
		$queryobj = new Gpu_model;
		foreach ($queryobj->query($sql) as $obj) {
			$out[] = array(
				'label' => (string) $obj->label,
				'count' => (int) $obj->count,
			);
		}
		jsonView($out);
	}

	/**
	 * Yes/No counts for button widgets
	 *
	 * @param string $column
	 **/
	public function get_button_widget($column = '')
	{
		$column = preg_replace("/[^a-z0-9_]/", '', strtolower($column));
		$allowed = array('hardware_raytracing', 'neural_accelerators');

		if (! $this->authorized() || $column === '' || ! in_array($column, $allowed, true)) {
			jsonView(array());
			return;
		}

		$filter = get_machine_group_filter('AND');
		$sql = "SELECT COUNT(CASE WHEN `$column` = 1 THEN 1 END) AS 'yes',
					COUNT(CASE WHEN `$column` = 0 THEN 1 END) AS 'no'
					FROM gpu
					LEFT JOIN reportdata USING (serial_number)
					WHERE 1=1
					$filter";

		$out = array();
		$queryobj = new Gpu_model;
		$rows = $queryobj->query($sql);
		if (! empty($rows[0])) {
			foreach ($rows[0] as $label => $value) {
				$out[] = array('label' => $label, 'count' => (int) $value);
			}
		}
		jsonView($out);
	}

	/**
     * Retrieve data in json format
     *
     **/
    public function get_data($serial_number = '')
    {
        // Remove non-serial number characters
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]/", '', $serial_number);

        $obj = new View();

        if (! $this->authorized()) {
            $obj->view('json', array('msg' => 'Not authorized'));
            return;
        }

        $queryobj = new Gpu_model;
        $gpu_tab = array();
        foreach($queryobj->retrieve_records($serial_number) as $gpuEntry){
            $gpu_tab[] = $gpuEntry->rs;
        }

        $obj->view('json', array('msg' => $gpu_tab));
    }

} // END class Gpu_controller
