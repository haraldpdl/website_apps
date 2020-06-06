<?php
/**
 * osCommerce Apps Marketplace Website
 *
 * @copyright (c) 2020 osCommerce; https://www.oscommerce.com
 * @license MIT; https://www.oscommerce.com/license/mit.txt
 */

namespace osCommerce\OM\Core\Site\Apps\SQL\ANSI;

use osCommerce\OM\Core\Registry;

class SaveAddOnFileInfo
{
    public static function execute(array $data): bool
    {
        $OSCOM_PDO_OLD = Registry::get('PDO_OLD');

        $row = [
            'title' => $data['title'],
            'description' => $data['description'],
        ];

        return $OSCOM_PDO_OLD->save('contrib_files', $row, [
            'public_id' => $data['public_id']
        ], [
            'prefix_tables' => false
        ]) === 1;
    }
}
