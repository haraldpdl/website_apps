<?php
/**
 * osCommerce Apps Marketplace Website
 *
 * @copyright (c) 2020 osCommerce; https://www.oscommerce.com
 * @license MIT; https://www.oscommerce.com/license/mit.txt
 */

namespace osCommerce\OM\Core\Site\Apps\SQL\ANSI;

use osCommerce\OM\Core\Registry;

use osCommerce\OM\Core\Site\Apps\Apps;

class GetAddOnFileInfo
{
    public static function execute(array $params): array
    {
        $OSCOM_PDO_OLD = Registry::get('PDO_OLD');

        $Qfile = $OSCOM_PDO_OLD->prepare('select left(f.title, :title_length) as title, f.description, f.public_id, f.author_name, f.userprofile_id, date_format(f.date_added, "%Y%m%d") as date_added from contrib_files f, contrib_packages p where f.public_id = :file_public_id and f.contrib_packages_id = p.id and p.public_id = :package_public_id and f.status = 1');
        $Qfile->bindInt(':title_length', Apps::TITLE_LENGTH);
        $Qfile->bindValue(':file_public_id', $params['file_public_id']);
        $Qfile->bindValue(':package_public_id', $params['package_public_id']);
        $Qfile->execute();

        return $Qfile->fetch();
    }
}
