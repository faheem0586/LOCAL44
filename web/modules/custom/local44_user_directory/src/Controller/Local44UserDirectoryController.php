<?php declare(strict_types = 1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\RendererInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Psr\Http\Client\ClientInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Returns responses for Local44 User Directory routes.
 */
 class Local44UserDirectoryController extends ControllerBase {

  /**
   * The controller constructor.
   */
  public function __construct(
    protected readonly MemberApiInterface $memberApi,
    protected readonly RendererInterface $renderer
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('local44_user_directory.member_api'),
      $container->get('renderer')
    );
  }

  /**
   * Builds the response.
   */
  public function members(): array {


    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

  public function pager(Request $request) {
   $query = $request->query->all();
   $memberList = $this->memberApi->getMemberList($query);

   return new JsonResponse([
     'members_list' => $this->renderer->render($memberList['#members_list']),
     'pager_url' => $memberList['#pager_url']
   ]);
  }

}
