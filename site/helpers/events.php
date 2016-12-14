<?php

/**
 * @version    CVS: 1.0.0
 * @package    Com_Events
 * @author     Nikolya <8527050+sankam-nikolya@users.noreply.github.com>
 * @copyright  2016 Nikolya
 * @license    GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 */
defined('_JEXEC') or die;

/**
 * Class EventsFrontendHelper
 *
 * @since  1.6
 */
class EventsHelpersEvents
{
	/**
	 * Get an instance of the named model
	 *
	 * @param   string  $name  Model name
	 *
	 * @return null|object
	 */
	public static function getModel($name)
	{
		$model = null;

		// If the file exists, let's
		if (file_exists(JPATH_SITE . '/components/com_events/models/' . strtolower($name) . '.php'))
		{
			require_once JPATH_SITE . '/components/com_events/models/' . strtolower($name) . '.php';
			$model = JModelLegacy::getInstance($name, 'EventsModel');
		}

		return $model;
	}

    /**
     * Gets the edit permission for an user
     *
     * @param   mixed  $item  The item
     *
     * @return  bool
     */
    public static function canUserEdit($item)
    {
        $permission = false;
        $user       = JFactory::getUser();

        if ($user->authorise('core.edit', 'com_events'))
        {
            $permission = true;
        }
        else
        {
            if (isset($item->created_by))
            {
                if ($user->authorise('core.edit.own', 'com_events') && $item->created_by == $user->id)
                {
                    $permission = true;
                }
            }
            else
            {
                $permission = true;
            }
        }

        return $permission;
    }

    /**
     * Gets is Ajax request
     *
     * @return  bool
     */
    public static function validateAjax()
    {
    	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            return true;
        } else {
            return false;
        }
    }

}
