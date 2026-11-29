<?php

use CFPropertyList\CFPropertyList;

class Gpu_model extends \Model {

	private $defaults = array(
		'model' => '',
		'vendor' => '',
		'num_cores' => '0',
		'vram' => '',
		'pcie_width' => '',
		'slot_name' => '',
		'device_id' => '',
		'gmux_version' => '',
		'efi_version' => '',
		'revision_id' => '',
		'rom_revision' => '',
		'metal' => 0,
		'metal_version' => null,
		'metal_family' => null,
		'hardware_raytracing' => null,
		'neural_accelerators' => null,
		'neural_engine_cores' => null,
		'max_working_set' => null,
	);

	private $integerColumns = array('num_cores', 'metal', 'neural_engine_cores', 'max_working_set');

	private $booleanColumns = array('hardware_raytracing', 'neural_accelerators');

	function __construct($serial='')
	{
		parent::__construct('id', 'gpu'); //primary key, tablename
		$this->rs['id'] = '';
		$this->rs['serial_number'] = $serial;
		foreach ($this->defaults as $key => $value) {
			$this->rs[$key] = $value;
		}
		
		if ($serial) {
			$this->retrieve_record($serial);
		}
		
		$this->serial_number = $serial;
	}
	
	// ------------------------------------------------------------------------

    
     /**
     * Get GPU models for widget
     *
     **/
     public function get_gpu_models()
     {
        $out = array();
        $sql = "SELECT COUNT(CASE WHEN model <> '' AND model IS NOT NULL THEN 1 END) AS count, model 
                FROM gpu
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY model
                ORDER BY count DESC";
        
        foreach ($this->query($sql) as $obj) {
            if ("$obj->count" !== "0") {
                $obj->model = $obj->model ? $obj->model : 'Unknown';
                $out[] = $obj;
            }
        }
        return $out;
     }
    
	/**
	 * Process data sent by postflight
	 *
	 * @param string data
	 * @author tuxudo
	 **/
	function process($plist)
	{
		
		if ( ! $plist){
			throw new Exception("Error Processing Request: No property list found", 1);
		}
		
		// Delete previous set        
		$this->deleteWhere('serial_number=?', $this->serial_number);

		$parser = new CFPropertyList();
		$parser->parse($plist, CFPropertyList::FORMAT_XML);
		$myList = $parser->toArray();

		foreach ($myList as $device) {
			// Check if we have a model
			if( ! is_array($device) || ! array_key_exists("model", $device) || ! is_scalar($device['model'])){
				continue;
			}

			// Start every GPU from defaults so values never carry over between GPUs
			foreach ($this->defaults as $key => $value) {
				$this->rs[$key] = $value;
				if (array_key_exists($key, $device)) {
					$this->rs[$key] = $this->sanitize_value($key, $device[$key], $value);
				}
			}

            // Set VRAM from shared VRAM
			if( isset($device['vram_shared']) && is_scalar($device['vram_shared'])){
				$this->rs['vram'] = substr($device['vram_shared']." (Shared)", 0, 255);
			}
            
            // Fix GMA950 memory
            $this->rs['vram'] = str_replace("spdisplays_integrated_vram","64 MB",$this->rs['vram']);
            
            // Fix GMA shared memory
            if (stripos($this->rs['model'], 'GMA') !== false && isset($device['vram']) && is_scalar($device['vram'])){
				$this->rs['vram'] = substr($device['vram']." (Shared)", 0, 255);
            }
            
            // Fix model names
            $this->rs['model'] = str_replace(array("GMA","ATY,Radeon"),array("Intel GMA","ATI Radeon"),$this->rs['model']);
            
            // Fix vendors name
            $this->rs['vendor'] = str_replace(array("sppci_vendor_amd","sppci_vendor_Nvidia","sppci_vendor_Apple"),array("AMD","NVIDIA","Apple"),$this->rs['vendor']);
            
			// Save the GPU
			$this->id = '';
			$this->save();
		}
	}

	/**
	 * Coerce a client value to the column type, falling back to the default
	 **/
	private function sanitize_value($key, $value, $default)
	{
		if ( ! is_scalar($value)) {
			return $default;
		}

		if (in_array($key, $this->booleanColumns, true)) {
			$value = filter_var($value, FILTER_VALIDATE_INT);
			return ($value === 0 || $value === 1) ? $value : null;
		}

		if (in_array($key, $this->integerColumns, true)) {
			$value = filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 0)));
			return $value === false ? $default : $value;
		}

		return substr(trim((string) $value), 0, 255);
	}
}
