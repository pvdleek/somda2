<?php
declare(strict_types=1);

namespace App\Model;

use App\Entity\Location;
use App\Entity\User;

final class SpotInput
{
    public ?int $existing_spot_id = null;

    public string $train_number = '';

    public string $route_number = '';

    public int $position_id = 1;

    public string $extra = '';

    public ?string $user_extra = null;

    public int $feedback_flag = 0;

    public function __construct(
        public User $user,
        public \DateTime $spot_date,
        public ?Location $location,
    ) {
    }
}
