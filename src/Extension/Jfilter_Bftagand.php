<?php
/**
 * @package   Plugin which modifies functionality of JFilter originally developed by blue-coder.com
 * @version   0.0.1
 * @author    https://www.brainforge.co.uk
 * @copyright Copyright (C) 2025 Jonathan Brain. All rights reserved.
 * @license   GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Brainforgeuk\Plugin\System\Jfilter_Bftagand\Extension;

use Joomla\CMS\Event\Application\AfterInitialiseEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

\defined('_JEXEC') or die;

final class Jfilter_Bftagand extends CMSPlugin implements SubscriberInterface
{
	protected $autoloadLanguage = true;

	protected $app;

    /**
     */
    public static function getSubscribedEvents(): array
    {
        return [
	        'onAfterInitialise'  => 'onAfterInitialise',
        ];
    }
	/*
	 */
	public function onAfterInitialise(AfterInitialiseEvent $event)
	{
		require_once dirname(__DIR__) . '/override/ResultsModel.php';
	}
}
