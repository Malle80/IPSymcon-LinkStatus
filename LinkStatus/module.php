<?php

class LinkStatus extends IPSModule
{
    public function Create()
    {
        parent::Create();
        $this->RegisterPropertyString('Devices', '[]');
        $this->RegisterPropertyBoolean('UsePower', false);
        $this->RegisterPropertyBoolean('UseEnergy', false);
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();
        $this->RegisterVariableBoolean('Status', 'Gesamtstatus', '~Switch', 10);
        foreach (['Power' => ['Gesamtleistung', 'W', 2, 20], 'Energy' => ['Gesamtenergie', 'kWh', 3, 30]] as $key => $settings) {
            [$label, $unit, $digits, $position] = $settings;
            $enabled = $this->ReadPropertyBoolean('Use' . $key);
            $profile = 'LinkStatus.' . $key;
            if ($enabled && !IPS_VariableProfileExists($profile)) {
                IPS_CreateVariableProfile($profile, 2);
                IPS_SetVariableProfileText($profile, '', ' ' . $unit);
                IPS_SetVariableProfileDigits($profile, $digits);
            }
            $this->MaintainVariable($key, $label, 2, $profile, $position, $enabled);
        }

        foreach ($this->GetReferenceList() as $id) {
            $this->UnregisterMessage($id, VM_UPDATE);
            $this->UnregisterMessage($id, OM_DELETE);
            $this->UnregisterReference($id);
        }
        $this->calculate(true);
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        if ($Message == OM_DELETE || ($Message == VM_UPDATE && ($Data[1] ?? true))) {
            $this->calculate(false, $Message == OM_DELETE ? $SenderID : 0);
        }
    }

    private function calculate(bool $subscribe, int $deleted = 0): void
    {
        $devices = json_decode($this->ReadPropertyString('Devices'), true) ?? [];
        $totals = ['Status' => false];
        foreach (['Power', 'Energy'] as $key) {
            if ($this->ReadPropertyBoolean('Use' . $key)) {
                $totals[$key] = 0.0;
            }
        }

        $seen = [];
        $valid = true;
        foreach ($devices as $device) {
            foreach (array_keys($totals) as $key) {
                $id = (int) ($device[$key] ?? 0);
                if ($id <= 0 || $id == $deleted || isset($seen[$key][$id]) ||
                    !IPS_VariableExists($id) || IPS_GetParent($id) == $this->InstanceID) {
                    $valid = false;
                    continue;
                }
                $type = IPS_GetVariable($id)['VariableType'];
                if ($key === 'Status' ? $type !== 0 : !in_array($type, [1, 2], true)) {
                    $valid = false;
                    continue;
                }
                $seen[$key][$id] = true;
                if ($subscribe) {
                    $this->RegisterReference($id);
                    $this->RegisterMessage($id, VM_UPDATE);
                    $this->RegisterMessage($id, OM_DELETE);
                }
                if ($key === 'Status') {
                    $totals[$key] = $totals[$key] || GetValue($id);
                } else {
                    $totals[$key] += GetValue($id);
                }
            }
        }
        foreach ($totals as $key => $value) {
            if ($this->GetValue($key) !== $value) {
                $this->SetValue($key, $value);
            }
        }
        $this->SetStatus(!$devices ? 104 : ($valid ? 102 : 201));
    }
}
