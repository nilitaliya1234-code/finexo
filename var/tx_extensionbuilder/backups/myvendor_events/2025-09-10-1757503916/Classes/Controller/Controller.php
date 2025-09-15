<?php

declare(strict_types=1);

namespace MyVendor\MyvendorEvents\Controller;


/**
 * This file is part of the "Events Manager" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025 nil <nilitaliya1801@gmail.com>, Compani
 */

/**
 * Controller
 */
class Controller extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * action index
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function indexAction(): \Psr\Http\Message\ResponseInterface
    {
        return $this->htmlResponse();
    }

    /**
     * action list
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function listAction(): \Psr\Http\Message\ResponseInterface
    {
        $s = $this->Repository->findAll();
        $this->view->assign('s', $s);
        return $this->htmlResponse();
    }

    /**
     * action show
     *
     * @param \MyVendor\MyvendorEvents\Domain\Model\ $
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function showAction(\MyVendor\MyvendorEvents\Domain\Model\ $): \Psr\Http\Message\ResponseInterface
    {
        $this->view->assign('', $);
        return $this->htmlResponse();
    }

    /**
     * action new
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function newAction(): \Psr\Http\Message\ResponseInterface
    {
        return $this->htmlResponse();
    }

    /**
     * action create
     *
     * @param \MyVendor\MyvendorEvents\Domain\Model\ $new
     */
    public function createAction(\MyVendor\MyvendorEvents\Domain\Model\ $new): \Psr\Http\Message\ResponseInterface
    {
        $this->addFlashMessage('The object was created. Please be aware that this action is publicly accessible unless you implement an access check. See https://docs.typo3.org/p/friendsoftypo3/extension-builder/master/en-us/User/Index.html', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::WARNING);
        $this->Repository->add($new);
        return $this->redirect('list');
    }

    /**
     * action edit
     *
     * @param \MyVendor\MyvendorEvents\Domain\Model\ $
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("")
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function editAction(\MyVendor\MyvendorEvents\Domain\Model\ $): \Psr\Http\Message\ResponseInterface
    {
        $this->view->assign('', $);
        return $this->htmlResponse();
    }

    /**
     * action update
     *
     * @param \MyVendor\MyvendorEvents\Domain\Model\ $
     */
    public function updateAction(\MyVendor\MyvendorEvents\Domain\Model\ $): \Psr\Http\Message\ResponseInterface
    {
        $this->addFlashMessage('The object was updated. Please be aware that this action is publicly accessible unless you implement an access check. See https://docs.typo3.org/p/friendsoftypo3/extension-builder/master/en-us/User/Index.html', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::WARNING);
        $this->Repository->update($);
        return $this->redirect('list');
    }

    /**
     * action delete
     *
     * @param \MyVendor\MyvendorEvents\Domain\Model\ $
     */
    public function deleteAction(\MyVendor\MyvendorEvents\Domain\Model\ $): \Psr\Http\Message\ResponseInterface
    {
        $this->addFlashMessage('The object was deleted. Please be aware that this action is publicly accessible unless you implement an access check. See https://docs.typo3.org/p/friendsoftypo3/extension-builder/master/en-us/User/Index.html', '', \TYPO3\CMS\Core\Messaging\AbstractMessage::WARNING);
        $this->Repository->remove($);
        return $this->redirect('list');
    }
}
