GPU module
==============

Details information on GPUs.

Table Schema
-----
* model - varchar(255) - model of the GPU
* vendor - varchar(255) - GPU vendor and vendor ID
* vram - varchar(255) - dedicated video memory, or shared video memory suffixed with "(Shared)"
* pcie_width - varchar(255) - PCIe width
* slot_name - varchar(255) - Name of PCIe slot
* device_id - varchar(255) - Device ID of card
* gmux_version - varchar(255) - gMux version
* efi_version - varchar(255) - EFI driver version of card
* revision_id - varchar(255) - Revision ID
* rom_revision - varchar(255) - ROM version of GPU
* metal - int(11) - What version of Metal supported on GPU
* num_cores - int(11) - Number of GPU cores
* metal_version - varchar(255) - String of Metal support of the GPU
* metal_family - varchar(255) - Highest Metal GPU family supported, e.g. `Apple 9` or `Mac 2`
* hardware_raytracing - int(11) - 1 if the GPU supports the Metal Apple 9 family or later (hardware-accelerated ray tracing, M3 and later), 0 if not, null if unknown
* neural_accelerators - int(11) - 1 if the GPU supports the Metal Apple 10 family or later (GPU Neural Accelerators, M5 and later), 0 if not, null if unknown
* neural_engine_cores - int(11) - Total Apple Neural Engine cores from the IORegistry (Apple GPU row only)
* max_working_set - bigint - Metal recommended maximum working set size in bytes

Metal fields are collected with PyObjC (`Metal` framework) and Neural Engine cores with `ioreg`. If either is unavailable the fields are left empty.




