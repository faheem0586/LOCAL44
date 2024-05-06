<?php

declare(strict_types=1);

namespace Drupal\local44_bundle\Entity\User;

use Drupal\file\Entity\File;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\local44_user_directory\MemberInterface;
use Drupal\user\Entity\User as UserBase;

/**
 * A bundle class for user entities.
 */
class Local44User extends UserBase implements Local44UserInterface {

  /**
   * {@inheritDoc}
   */
  public function isMember(): bool {
    if ($this->hasRole(Local44UserInterface::ROLE_MEMBER)) {
      return TRUE;
    }
    return FALSE;
  }

  /**
   * {@inheritdoc}
   */
  public function setResume($fid): self {
    $this->set(Local44UserInterface::FIELD_RESUME, $fid);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function hasResume(): bool {
    return !($this->get(Local44UserInterface::FIELD_RESUME)->isEmpty()) && $this->get(Local44UserInterface::FIELD_RESUME)->referencedEntities();
  }


  /**
   * {@inheritdoc}
   */
  public function getResume() {
    return $this->hasResume() ? $this->get(Local44UserInterface::FIELD_RESUME)->referencedEntities()[0] : NULL;
  }


  /**
   * {@inheritdoc}
   */
  public function getResumeUrl(): ?string {
    return $this->hasResume() ? $this->get(Local44UserInterface::FIELD_RESUME)->referencedEntities()[0]->getFileUri() : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function hasMemberId(): bool {
    // For Future Use.
    return FALSE;
  }

  /**
   * {@inheritdoc}
   */
  public function getMemberId(): int {
    // For Future Use.
    return 0;
  }

  /**
   * {@inheritdoc}
   */
  public function hasMemberUid(): bool {
    if (!empty($this->get(Local44UserInterface::FIELD_MEMBER_UID)->getValue())) {
      return TRUE;
    }
    return FALSE;
  }

  /**
   * {@inheritdoc}
   */
  public function getMemberUid(): ?int {
    if ($this->hasMemberUid()) {
      return (int) $this->get(Local44UserInterface::FIELD_MEMBER_UID)->getString();
    }
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function loadMember(): ?MemberInterface {
    if ($this->hasMemberUid()) {
      return \Drupal::service('local44_user_directory.member_api')->getMember($this->getMemberUid());
    }
    // Since there's no member to return, return null.
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getUserPicture(): string | NULL {
    // Get the user picture field value.
    $userPicture = $this->get(Local44UserInterface::USER_PICTURE)->getValue();

    if ($userPicture) {
      $fileEntity = File::load($userPicture[0]['target_id']);
      if ($fileEntity) {
        $absolutePath = $fileEntity->createFileUrl(FALSE);
        return $absolutePath;
      }
    }
    return NULL;

  }

}
