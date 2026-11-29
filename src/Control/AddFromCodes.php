<?php

namespace Sunnysideup\EcommerceCustomProductLists\Control;

use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Core\Config\Config;
use SilverStripe\Security\Permission;
use SilverStripe\Security\SecurityToken;
use Sunnysideup\Ecommerce\Model\Extensions\EcommerceRole;
use Sunnysideup\EcommerceCustomProductLists\Model\CustomProductList;

/**
 * provides data for the price cards that are printed in store!
 *
 */
class AddFromCodes extends Controller
{
    public function index($url)
    {
        if(! Permission::check(Config::inst()->get(EcommerceRole::class, 'admin_permission_code'))) {
            return $this->httpError(403, 'You do not have permissions to write this Custom Product List');
        }
        $request = $this->getRequest();
        $codes = $request->requestVar('codes');
        if(! is_string($codes) || trim($codes) === '') {
            return $this->httpError(500, 'Could not find list');
        }
        // creating a record needs a valid security token (CSRF protection).
        // links without a token get a confirmation form that posts the token.
        if(! SecurityToken::inst()->checkRequest($request)) {
            return $this->confirmationForm($codes);
        }
        $list = CustomProductList::create();
        $list
            ->AddProductCodesToString($codes)
            ->write();
        return $this->redirect($list->CMSEditLink());
    }

    protected function confirmationForm(string $codes): string
    {
        $token = SecurityToken::inst();
        $action = Director::baseURL() . ltrim((string) $this->getRequest()->getURL(), '/');

        return '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Create custom product list</title></head><body>'
            . '<form method="post" action="' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '">'
            . '<p>Create a new custom product list from the selected products?</p>'
            . '<input type="hidden" name="codes" value="' . htmlspecialchars($codes, ENT_QUOTES, 'UTF-8') . '">'
            . '<input type="hidden" name="' . htmlspecialchars($token->getName(), ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($token->getValue(), ENT_QUOTES, 'UTF-8') . '">'
            . '<input type="submit" value="Create list">'
            . '</form></body></html>';
    }
}
