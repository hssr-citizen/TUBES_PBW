<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Config\Database;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        $this->helpers = ['form', 'url', 'inventory'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    protected function renderPage(string $title, string $page, array $data = [], array $assets = [])
    {
        helper('inventory');
        $db = Database::connect();
        $data['pendingAdjustments'] = $db->table('adjustment_requests')->where('status', 'pending')->countAllResults()
            + $db->table('stock_change_requests')->where('status', 'pending')->countAllResults();
        return view('layout', [
            'title' => $title,
            'content' => view($page, $data),
            'currentUser' => [
                'id' => session()->get('user_id'),
                'name' => session()->get('user_name'),
                'email' => session()->get('user_email'),
                'role' => session()->get('role'),
            ],
            'pendingAdjustments' => $data['pendingAdjustments'],
            'pageStyles' => $assets['styles'] ?? [],
            'pageScripts' => $assets['scripts'] ?? [],
        ]);
    }
}
