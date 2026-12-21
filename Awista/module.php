<?php

declare(strict_types=1);

/** General functions */
require_once __DIR__ . '/../libs/_traits.php';

/** Namespaced traits */
use Wilkware\WasteManagement\DebugHelper;
use Wilkware\WasteManagement\EventHelper;
use Wilkware\WasteManagement\FormatHelper;
use Wilkware\WasteManagement\FormHelper;
use Wilkware\WasteManagement\ServiceHelper;
use Wilkware\WasteManagement\VariableHelper;
use Wilkware\WasteManagement\VisualisationHelper;

/**
 * Class Awista
 */
class Awista extends IPSModuleStrict
{
    // -------------------------------------------------------------------------
    // Traits
    // -------------------------------------------------------------------------

    use DebugHelper;
    use EventHelper;
    use FormatHelper;
    use FormHelper;
    use ServiceHelper;
    use VariableHelper;
    use VisualisationHelper;

    // -------------------------------------------------------------------------
    // Services
    // -------------------------------------------------------------------------

    /** @var string Service Provider */
    private const SERVICE_PROVIDER = 'awist';

    /** @var string Service API Url (GraphQL endpoint of the AWISTA Kommunal app) */
    private const SERVICE_APIURL = 'https://www.awista-app.de/graphql';

    /** @var string Service User Agent */
    private const SERVICE_USERAGENT = 'Symcon WasteManagement';

    /** @var int Number of days for which the pickup dates are requested */
    private const SERVICE_DAYS = 90;

    /** @var string Pseudo bin type for the christmas tree collection (own field of the service) */
    private const XMAS_TREE = 'XMAS_TREE';

    /** @var array<int,array{0:string,1:string,2:string}> Fractions (index => [bin type, ident, name]) */
    private const SERVICE_FRACTIONS = [
        1 => ['TRASH', 'ResidualWaste', 'Residual waste bin'],
        2 => ['ORGANIC_WASTE', 'OrganicWaste', 'Organic waste bin'],
        3 => ['WASTE_PAPER', 'PaperWaste', 'Paper bin'],
        4 => ['RECYCABLE_WASTE', 'RecyclableWaste', 'Recyclables bin'],
        5 => [self::XMAS_TREE, 'ChristmasTree', 'Christmas tree'],
    ];

    /** @var string Pattern of an address ID (UUID, also part of the web calendar address) */
    private const ADDRESS_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    // -------------------------------------------------------------------------
    // IO Keys
    // -------------------------------------------------------------------------

    /** @var string IO Address Name */
    private const IO_NAME = 'name';

    /** @var string IO Address Search Result */
    private const IO_ADDRESSES = 'addresses';

    /** @var string IO Bin types offered for the address */
    private const IO_BINS = 'bins';

    // -------------------------------------------------------------------------
    // Status Codes
    // -------------------------------------------------------------------------

    /** @var int Status Service Error */
    private const STATUS_SERVICE_ERROR = 203;

    // -------------------------------------------------------------------------
    // Methods
    // -------------------------------------------------------------------------

    /**
     * In contrast to Construct, this function is called only once when creating the instance and starting Symcon.
     *
     * @return void
     */
    public function Create(): void
    {
        // Never delete this line!
        parent::Create();

        // Service Provider
        $this->RegisterPropertyString('serviceProvider', self::SERVICE_PROVIDER);
        $this->RegisterPropertyString('serviceCountry', 'de');

        // Waste Management
        $this->RegisterPropertyString('addressID', 'null');
        foreach (array_keys(self::SERVICE_FRACTIONS) as $i) {
            $this->RegisterPropertyBoolean('fractionID' . $i, false);
        }

        // Visualisation
        $this->RegisterPropertyBoolean('settingsTileVisu', false);
        $this->RegisterPropertyString('settingsTileColors', '[]');
        $this->RegisterPropertyInteger('settingsAccentToday', -1);
        $this->RegisterPropertyInteger('settingsAccentTomorrow', -1);
        $this->RegisterPropertyInteger('settingsTonneAlpha', 100);
        $this->RegisterPropertyBoolean('settingsTonneColor', true);
        $this->RegisterPropertyInteger('settingsTileMaxView', 2);
        $this->RegisterPropertyBoolean('settingsHtmlBox', true);
        $this->RegisterPropertyBoolean('settingsLookAhead', false);
        $this->RegisterPropertyString('settingsLookTime', '{"hour":12,"minute":0,"second":0}');

        // Advanced Settings
        $this->RegisterPropertyBoolean('settingsActivate', true);
        $this->RegisterPropertyBoolean('settingsVariables', false);
        $this->RegisterPropertyInteger('settingsScript', 0);
        $this->RegisterPropertyInteger('settingsDataCheck', 0);

        // Attributes for dynamic configuration forms
        $this->RegisterAttributeString('io', serialize($this->PrepareIO()));

        // Register daily update and look ahead timer
        $this->RegisterTimer('UpdateTimer', 0, 'AWIST_Update($_IPS[\'TARGET\']);');
        $this->RegisterTimer('LookAheadTimer', 0, 'AWIST_LookAhead($_IPS[\'TARGET\']);');

        // Set visualization type to 0 (no visualization until enabled in ApplyChanges)
        $this->SetVisualizationType(0);
    }

    /**
     * This function is called when deleting the instance during operation and when updating via "Module Control".
     *
     * @return void
     */
    public function Destroy(): void
    {
        // Never delete this line!
        parent::Destroy();
    }

    /**
     * The content can be overwritten in order to transfer a self-created configuration page.
     *
     * @return string Content of the configuration page.
     */
    public function GetConfigurationForm(): string
    {
        // Get Basic Form
        $form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);

        // Extract Version
        $ins = IPS_GetInstance($this->InstanceID);
        $mod = IPS_GetModule($ins['ModuleInfo']['ModuleID']);
        $lib = IPS_GetLibrary($mod['LibraryID']);
        $this->ModifyFormElement($form['actions'], 'Version', function (array &$element) use ($lib): void
        {
            $element['caption'] = sprintf('v%s.%d', $lib['Version'], $lib['Build']);
        });

        // Service Provider
        $this->ModifyFormElement($form['elements'], 'serviceProvider', function (array &$element): void
        {
            $element['options'] = $this->GetProviderOptions();
        });
        $this->ModifyFormElement($form['elements'], 'serviceCountry', function (array &$element): void
        {
            $element['options'] = $this->GetCountryOptions(self::SERVICE_PROVIDER);
        });

        // Address searched or selected
        $aId = $this->ReadPropertyString('addressID');
        $io = unserialize($this->ReadAttributeString('io'));
        $this->LogDebug(__FUNCTION__, 'addressID=' . $aId);
        $options = $io[self::IO_ADDRESSES];
        if (($aId != 'null') && empty($options)) {
            $options[] = ['caption' => ($io[self::IO_NAME] != '') ? $io[self::IO_NAME] : $aId, 'value' => $aId];
        }
        if (!empty($options)) {
            array_unshift($options, $this->GetPrompt());
            $this->ModifyFormElement($form['elements'], 'addressID', function (array &$element) use ($options): void
            {
                $element['options'] = $options;
                $element['visible'] = true;
            });
        }

        // Fractions (only the bins offered for the address)
        if ($aId != 'null') {
            $this->ModifyFormElement($form['elements'], 'fractionLabel', function (array &$element): void
            {
                $element['visible'] = true;
            });
            foreach (self::SERVICE_FRACTIONS as $i => $fract) {
                if ($this->IsOffered($fract[0], $io[self::IO_BINS])) {
                    $this->ModifyFormElement($form['elements'], 'fractionID' . $i, function (array &$element): void
                    {
                        $element['visible'] = true;
                    });
                }
            }
        }

        // Only add default element if we do not have anything in persistence
        $colors = json_decode($this->ReadPropertyString('settingsTileColors'), true);
        if (empty($colors)) {
            $this->ModifyFormElement($form['elements'], 'settingsTileColors', function (array &$element): void
            {
                $element['values'] = $this->GetTileValues();
            });
        }

        // Return Form
        return json_encode($form);
    }

    /**
     * Is executed when "Apply" is pressed on the configuration page and immediately after the instance has been created.
     *
     * @return void
     */
    public function ApplyChanges(): void
    {
        // Never delete this line!
        parent::ApplyChanges();

        // No heavy work before the kernel is ready
        if (IPS_GetKernelRunlevel() !== KR_READY) {
            $this->RegisterMessage(0, IPS_KERNELSTARTED);
            return;
        }

        $aId = $this->ReadPropertyString('addressID');
        $activate = $this->ReadPropertyBoolean('settingsActivate');
        $tilevisu = $this->ReadPropertyBoolean('settingsTileVisu');
        $htmlbox = $this->ReadPropertyBoolean('settingsHtmlBox');
        $lookahead = $this->ReadPropertyBoolean('settingsLookAhead');
        $this->LogDebug(__FUNCTION__, 'addressID=' . $aId);
        // Safety default
        $this->SetTimerInterval('UpdateTimer', 0);
        $this->SetTimerInterval('LookAheadTimer', 0);
        // Support for Tile Visu (v7.x)
        $this->MaintainVariable('Widget', $this->Translate('Pickup'), VARIABLETYPE_STRING, ['PRESENTATION' => VARIABLE_PRESENTATION_WEB_CONTENT], 0, $tilevisu && $htmlbox);
        // Data check (optional warning variable)
        $this->MaintainDataWarning();
        // Set status
        $status = ($aId == 'null') ? 201 : 102;
        // All okay
        if ($status == 102) {
            // Update visualization
            $this->SetVisualizationType($tilevisu ? ((float) IPS_GetKernelVersion() < 9.1 ? 1 : 2) : 0);
            if ($tilevisu) {
                $this->UpdateVisualizationValue(json_encode([
                    'todayColor'    => $this->GetColorFormatted($this->ReadPropertyInteger('settingsAccentToday')),
                    'tomorrowColor' => $this->GetColorFormatted($this->ReadPropertyInteger('settingsAccentTomorrow')),
                    'tonneAlpha'    => $this->ReadPropertyInteger('settingsTonneAlpha') . '%',
                    'tonneColor'    => $this->ReadPropertyBoolean('settingsTonneColor'),
                    'tileMaxView'   => $this->ReadPropertyInteger('settingsTileMaxView')
                ]));
            }
            $this->CreateVariables();
            if ($activate == true) {
                // Recalculate time
                $this->UpdateTimerInterval('UpdateTimer', 0, 10, 0);
                $this->LogDebug(__FUNCTION__, 'Update timer activated!');
                if ($lookahead && $tilevisu) {
                    $time = json_decode($this->ReadPropertyString('settingsLookTime'), true);
                    if (($time['hour'] == 0) && ($time['minute'] <= 30)) {
                        $this->LogDebug(__FUNCTION__, 'LookAhead time too early!');
                    } else {
                        $this->UpdateTimerInterval('LookAheadTimer', $time['hour'], $time['minute'], $time['second']);
                    }
                }
            } else {
                $status = 104;
            }
        }
        $this->SetStatus($status);
    }

    /**
     * The content of the function can be overwritten in order to carry out own reactions to certain messages.
     *
     * @param int $TimeStamp Continuous counter timestamp
     * @param int $SenderID Sender ID
     * @param int $Message ID of the message
     * @param array<mixed> $Data Data of the message
     *
     * @return void
     */
    public function MessageSink(int $TimeStamp, int $SenderID, int $Message, array $Data): void
    {
        if ($Message === IPS_KERNELSTARTED) {
            $this->ApplyChanges();
        }
    }

    /**
     * Is called by the configuration form (search, selection) and by the tile (tap on 'Today').
     *
     * @param string $ident Ident of the action
     * @param mixed $value The value to be set
     *
     * @return void
     */
    public function RequestAction(string $ident, mixed $value): void
    {
        $this->LogDebug(__FUNCTION__, $ident . ' => ' . $value);
        // Dispatch form actions (no eval, values can contain user input)
        switch ($ident) {
            case 'OnSearchAddress':
                $this->OnSearchAddress((string) $value);
                break;
            case 'OnChangeAddress':
                $this->OnChangeAddress((string) $value);
                break;
            case 'LookAhead':
                $this->LookAhead();
                break;
            default:
                $this->LogDebug(__FUNCTION__, 'Unknown ident: ' . $ident);
        }
    }

    /**
     * Shows the pickups of the following days in the tile visu.
     *
     * AWIST_LookAhead($id);
     *
     * @return void
     */
    public function LookAhead(): void
    {
        // Check instance state (after a service error the variables still hold valid dates)
        if (!in_array($this->GetStatus(), [102, self::STATUS_SERVICE_ERROR])) {
            $this->LogDebug(__FUNCTION__, 'Status: Instance is not active.');
            return;
        }
        // Check tile visu
        if ($this->ReadPropertyBoolean('settingsTileVisu') === false) {
            $this->LogDebug(__FUNCTION__, 'WARNING: TileVisu is not active.');
            return;
        }
        // fractions convert to name => ident
        $waste = [];
        foreach (self::SERVICE_FRACTIONS as $i => $fract) {
            if ($this->ReadPropertyBoolean('fractionID' . $i)) {
                $waste[$this->Translate($fract[2])] = ['ident' => $fract[1], 'date' => $this->GetValue($fract[1])];
            }
        }
        $this->LogDebug(__FUNCTION__, $waste);
        // update tile widget
        $list = json_decode($this->ReadPropertyString('settingsTileColors'), true);
        $this->BuildWidget($waste, $list, true);
        // set timer to the next day
        $time = json_decode($this->ReadPropertyString('settingsLookTime'), true);
        $this->UpdateTimerInterval('LookAheadTimer', $time['hour'], $time['minute'], $time['second']);
        // send a complete update message to the display, as parameters may have changed
        $this->UpdateVisualizationValue($this->GetFullUpdateMessage());
    }

    /**
     * Gets the next pickup dates for the selected disposals.
     *
     * AWIST_Update($id);
     *
     * @return void
     */
    public function Update(): void
    {
        // Check instance state (a previous service error must not block the retry)
        if (!in_array($this->GetStatus(), [102, self::STATUS_SERVICE_ERROR])) {
            $this->LogDebug(__FUNCTION__, 'Status: Instance is not active.');
            return;
        }

        // (1) Get the pickup dates of the next days
        $pickups = $this->RequestSchedule($this->ReadPropertyString('addressID'));
        if ($pickups === false) {
            $this->LogDebug(__FUNCTION__, 'Get dates failed!');
            $this->LogMessage('Could not retrieve collection dates from service (see debug for details)!', KL_ERROR);
            $this->SetServiceError(self::STATUS_SERVICE_ERROR);
            return;
        }
        $this->SetStatus(102);

        // (2) fractions convert to name => ident
        $waste = [];
        $types = [];
        foreach (self::SERVICE_FRACTIONS as $i => $fract) {
            if ($this->ReadPropertyBoolean('fractionID' . $i)) {
                $name = $this->Translate($fract[2]);
                $waste[$name] = ['ident' => $fract[1], 'date' => ''];
                $types[$fract[0]] = $name;
            }
        }

        // (3) find next date per fraction (holiday shifts are already included by the service)
        $today = date('Y-m-d');
        foreach ($pickups as $pickup) {
            if (($pickup['date'] < $today) || !isset($types[$pickup['type']])) {
                continue;
            }
            $name = $types[$pickup['type']];
            if ($waste[$name]['date'] == '') {
                $waste[$name]['date'] = date('d.m.Y', strtotime($pickup['date']));
            }
        }
        $this->LogDebug(__FUNCTION__, $waste);

        // write data to variable
        foreach ($waste as $var) {
            $this->SetValueString($var['ident'], $var['date']);
        }

        // check data (warning variable & log)
        $this->CheckWasteData($waste);

        // build tile widget
        $btw = $this->ReadPropertyBoolean('settingsTileVisu');
        if ($btw == true) {
            $list = json_decode($this->ReadPropertyString('settingsTileColors'), true);
            $this->BuildWidget($waste, $list);
        }

        // execute Script
        $script = $this->ReadPropertyInteger('settingsScript');
        if ($script != 0) {
            if (IPS_ScriptExists($script)) {
                $rs = IPS_RunScriptEx($script, ['TIMESTAMP' => time(), 'INSTANCE' => $this->InstanceID, 'DATA' => json_encode($waste)]);
                $this->LogDebug(__FUNCTION__, 'Script Execute (Return Value): ' . $rs);
            } else {
                $this->LogDebug(__FUNCTION__, 'Update: Script #' . $script . ' does not exist!');
            }
        }

        // calculate next update interval
        if ($this->ReadPropertyBoolean('settingsActivate')) {
            $this->UpdateTimerInterval('UpdateTimer', 0, 10, 0);
        }

        if ($btw == true) {
            // send a complete update message to the display, as parameters may have changed
            $this->UpdateVisualizationValue($this->GetFullUpdateMessage());
        }
    }

    /**
     * If the HTML-SDK is to be used, this function must be overwritten in order to return the HTML content.
     *
     * @return string Initial display of a representation via HTML SDK
     */
    public function GetVisualizationTile(): string
    {
        // The return of GetFullUpdateMessage is JSON, json_encode quotes and escapes it for the script call
        $initialHandling = '<script>handleMessage(' . json_encode($this->GetFullUpdateMessage()) . ');</script>';
        // Important: $initialHandling at the end, as the handleMessage function is only defined in the HTML
        return file_get_contents(__DIR__ . '/module.html') . $initialHandling;
    }

    /**
     * User has started an address search (street and house number or address ID).
     *
     * @param string $search Search term
     *
     * @return void
     */
    protected function OnSearchAddress(string $search): void
    {
        $search = trim($search);
        $this->LogDebug(__FUNCTION__, $search);
        if (preg_match(self::ADDRESS_PATTERN, $search)) {
            $address = $this->RequestAddress($search);
            $addresses = is_array($address) ? [['caption' => $address['name'], 'value' => $address['id']]] : $address;
        } elseif (mb_strlen($search) < 3) {
            $this->EchoMessage('Please enter street and house number!');
            return;
        } else {
            $addresses = $this->SearchAddresses($search);
        }
        if ($addresses === false) {
            $this->EchoMessage('Service request failed (see log/debug)!');
            return;
        }
        $addresses ??= [];
        if (empty($addresses)) {
            $this->EchoMessage('No address found! Please enter street and house number.');
        }
        $io = $this->PrepareIO();
        $io[self::IO_ADDRESSES] = $addresses;
        $this->WriteAttributeString('io', serialize($io));
        // Address selection
        $options = $addresses;
        array_unshift($options, $this->GetPrompt());
        $this->UpdateFormField('addressID', 'options', json_encode($options));
        $this->UpdateFormField('addressID', 'value', 'null');
        $this->UpdateFormField('addressID', 'visible', !empty($addresses));
        $this->UpdateFractions(null);
        // Exactly one hit, select it directly
        if (count($addresses) == 1) {
            $this->UpdateFormField('addressID', 'value', $addresses[0]['value']);
            $this->OnChangeAddress($addresses[0]['value']);
        }
    }

    /**
     * User has selected an address.
     *
     * @param string $id Address ID
     *
     * @return void
     */
    protected function OnChangeAddress(string $id): void
    {
        $this->LogDebug(__FUNCTION__, $id);
        $io = unserialize($this->ReadAttributeString('io'));
        $io[self::IO_NAME] = '';
        $io[self::IO_BINS] = [];
        foreach ($io[self::IO_ADDRESSES] as $address) {
            if ($address['value'] == $id) {
                $io[self::IO_NAME] = $address['caption'];
            }
        }
        if ($id != 'null') {
            // Offered bins (on error all disposals are shown)
            $address = $this->RequestAddress($id);
            if (is_array($address)) {
                $io[self::IO_BINS] = $address['bins'];
            }
        }
        $this->WriteAttributeString('io', serialize($io));
        $this->UpdateFractions(($id != 'null') ? $io[self::IO_BINS] : null);
    }

    /**
     * Shows the fraction checkboxes of the offered bins or hides all of them.
     *
     * @param ?list<string> $bins Offered bin types (empty = unknown, all) or null to hide all
     *
     * @return void
     */
    protected function UpdateFractions(?array $bins): void
    {
        $this->UpdateFormField('fractionLabel', 'visible', $bins !== null);
        foreach (self::SERVICE_FRACTIONS as $i => $fract) {
            $offered = ($bins !== null) && $this->IsOffered($fract[0], $bins);
            $this->UpdateFormField('fractionID' . $i, 'visible', $offered);
            if (($bins !== null) && !$offered) {
                $this->UpdateFormField('fractionID' . $i, 'value', false);
            }
        }
    }

    /**
     * Create the variables for the fractions.
     *
     * @return void
     */
    protected function CreateVariables(): void
    {
        // how to maintain?
        $variable = $this->ReadPropertyBoolean('settingsVariables');
        foreach (self::SERVICE_FRACTIONS as $i => $fract) {
            $enabled = $this->ReadPropertyBoolean('fractionID' . $i);
            $this->MaintainVariable($fract[1], $this->Translate($fract[2]), VARIABLETYPE_STRING, ['ICON' => 'trash-can', 'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION], $i, $enabled || $variable);
        }
    }

    /**
     * Initialize the IO interface array
     *
     * @return array<string,mixed> IO interface data
     */
    protected function PrepareIO(): array
    {
        return [self::IO_NAME => '', self::IO_ADDRESSES => [], self::IO_BINS => []];
    }

    /**
     * Checks if a bin type is offered for the address (christmas tree always, unknown offer = all).
     *
     * @param string $type Bin type
     * @param list<string> $bins Offered bin types
     *
     * @return bool True if offered
     */
    private function IsOffered(string $type, array $bins): bool
    {
        return ($type == self::XMAS_TREE) || empty($bins) || in_array($type, $bins);
    }

    /**
     * Default waste groups for the tile visu, the recyclables bin of AWISTA is the yellow bin.
     *
     * @return list<array{Type:string,Term:mixed,Color:int,Match:string}> List values
     */
    private function GetTileValues(): array
    {
        $values = $this->GetWasteValues();
        foreach ($values as &$value) {
            if ($value['Type'] == 'yellow') {
                $value['Match'] .= '|wertstoff';
            }
        }
        return $values;
    }

    /**
     * Selection prompt for the address list.
     *
     * @return array<string,string> Select option
     */
    private function GetPrompt(): array
    {
        return ['caption' => $this->Translate('Please select ...') . str_repeat(' ', 79), 'value' => 'null'];
    }

    /**
     * Show message via popup
     *
     * @param string $caption echo message
     *
     * @return void
     */
    private function EchoMessage(string $caption): void
    {
        $this->UpdateFormField('EchoMessage', 'caption', $this->Translate($caption));
        $this->UpdateFormField('EchoPopup', 'visible', true);
    }

    /**
     * Search addresses (only hits with house number, i.e. with an address ID).
     *
     * @param string $search Street and house number
     *
     * @return list<array<string,string>>|false Select options or false on error
     */
    private function SearchAddresses(string $search): array|false
    {
        $query = 'query searchAddress($input: String!) { searchAddress(query: $input) { streetName houseNumber address { id zipCode districtName } } }';
        $data = $this->ServiceRequest($query, ['input' => $search]);
        if ($data === false) {
            return false;
        }
        $addresses = [];
        foreach ($data['searchAddress'] ?? [] as $hit) {
            if (!isset($hit['address']['id'])) {
                continue;
            }
            $addresses[] = [
                'caption' => $this->FormatAddress($hit['streetName'] ?? '', $hit['houseNumber'] ?? '', $hit['address']['zipCode'] ?? '', $hit['address']['districtName'] ?? ''),
                'value'   => (string) $hit['address']['id'],
            ];
        }
        $this->LogDebug(__FUNCTION__, $addresses);
        return $addresses;
    }

    /**
     * Get an address with its offered bins.
     *
     * @param string $id Address ID
     *
     * @return array{id:string,name:string,bins:list<string>}|null|false Address, null if unknown or false on error
     */
    private function RequestAddress(string $id): array|null|false
    {
        $query = 'query addressDetails($addressId: ID!) { address(id: $addressId) { id streetName houseNumber zipCode districtName availableWasteCollectionBins { type } } }';
        $data = $this->ServiceRequest($query, ['addressId' => $id]);
        if ($data === false) {
            return false;
        }
        $address = $data['address'] ?? null;
        if (!is_array($address)) {
            $this->LogDebug(__FUNCTION__, 'Unknown address: ' . $id);
            return null;
        }
        return [
            'id'   => (string) $address['id'],
            'name' => $this->FormatAddress($address['streetName'] ?? '', $address['houseNumber'] ?? '', $address['zipCode'] ?? '', $address['districtName'] ?? ''),
            'bins' => array_map('strval', array_column($address['availableWasteCollectionBins'] ?? [], 'type')),
        ];
    }

    /**
     * Get the pickup dates of the next days, sorted by date.
     *
     * @param string $id Address ID
     *
     * @return list<array{date:string,type:string}>|false Pickups (date as Y-m-d) or false on error
     */
    private function RequestSchedule(string $id): array|false
    {
        $query = 'query schedule($addressId: ID!, $startDate: DateTime!, $endDate: DateTime!) { address(id: $addressId) { xmasTreeCollectionDate wasteCollectionSchedule(startDate: $startDate, endDate: $endDate) { date wasteCollectionBins { type } } } }';
        $data = $this->ServiceRequest($query, [
            'addressId' => $id,
            'startDate' => date('c', strtotime('today')),
            'endDate'   => date('c', strtotime('today +' . self::SERVICE_DAYS . ' days')),
        ]);
        if ($data === false) {
            return false;
        }
        $address = $data['address'] ?? null;
        if (!is_array($address)) {
            $this->LogDebug(__FUNCTION__, 'Unknown address: ' . $id);
            return false;
        }
        // the date already belongs to the local time zone (e.g. 2027-01-05T00:00:00.000+01:00)
        $pickups = [];
        foreach ($address['wasteCollectionSchedule'] ?? [] as $entry) {
            foreach ($entry['wasteCollectionBins'] ?? [] as $bin) {
                $pickups[] = ['date' => substr((string) $entry['date'], 0, 10), 'type' => (string) $bin['type']];
            }
        }
        if (!empty($address['xmasTreeCollectionDate'])) {
            $pickups[] = ['date' => substr((string) $address['xmasTreeCollectionDate'], 0, 10), 'type' => self::XMAS_TREE];
        }
        usort($pickups, fn (array $a, array $b): int => strcmp($a['date'], $b['date']));
        $this->LogDebug(__FUNCTION__, 'Pickups: ' . count($pickups));
        return $pickups;
    }

    /**
     * Formats an address for the selection list, e.g. 'Merkurstraße 45, 40223 Bilk'.
     *
     * @param string $street Street name
     * @param string $number House number
     * @param string $zip Zip code
     * @param string $district District name
     *
     * @return string Formatted address
     */
    private function FormatAddress(string $street, string $number, string $zip, string $district): string
    {
        $place = trim($zip . ' ' . $district);
        return trim($street . ' ' . $number) . (($place != '') ? ', ' . $place : '');
    }

    /**
     * Sends a GraphQL request to the service.
     *
     * @param string $query GraphQL query
     * @param array<string,mixed> $variables Query variables
     *
     * @return array<string,mixed>|false Data of the response or false on error
     */
    private function ServiceRequest(string $query, array $variables): array|false
    {
        $curl = curl_init(self::SERVICE_APIURL);
        curl_setopt_array($curl, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode(['query' => $query, 'variables' => $variables]),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_USERAGENT      => self::SERVICE_USERAGENT,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => self::$CONNECT_TIMEOUT,
            CURLOPT_TIMEOUT        => self::$TIMEOUT,
        ]);
        $response = curl_exec($curl);
        $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $this->LogDebug(__FUNCTION__, json_encode($variables) . ' => HTTP ' . $code . ': ' . substr((string) $response, 0, 200));
        if (!is_string($response) || ($code != 200)) {
            $this->LogDebug(__FUNCTION__, 'ERROR: ' . (curl_errno($curl) ? curl_error($curl) : 'HTTP ' . $code));
            return false;
        }
        $json = json_decode($response, true);
        if (!is_array($json) || !empty($json['errors']) || !is_array($json['data'] ?? null)) {
            $this->LogDebug(__FUNCTION__, 'ERROR: Invalid response: ' . substr($response, 0, 500));
            return false;
        }
        return $json['data'];
    }

    /**
     * Generate a message that updates all elements in the HTML display.
     *
     * @return string JSON encoded message information
     */
    private function GetFullUpdateMessage(): string
    {
        $buffer = $this->GetBuffer('WasteData');
        if (empty($buffer)) {
            $this->Update();
            // Read the buffer again, if there is still no data available, return an empty result
            $buffer = $this->GetBuffer('WasteData');
            if (empty($buffer)) {
                $buffer = '[]';
            }
        }
        $wd = json_decode($buffer, true);
        $ac = [
            'todayColor'    => $this->GetColorFormatted($this->ReadPropertyInteger('settingsAccentToday')),
            'tomorrowColor' => $this->GetColorFormatted($this->ReadPropertyInteger('settingsAccentTomorrow')),
            'tonneAlpha'    => $this->ReadPropertyInteger('settingsTonneAlpha') . '%',
            'tonneColor'    => $this->ReadPropertyBoolean('settingsTonneColor'),
            'tileMaxView'   => $this->ReadPropertyInteger('settingsTileMaxView'),
        ];
        $result = array_merge($ac, $wd);
        $this->LogDebug(__FUNCTION__, $result);
        return json_encode($result);
    }
}
