<?php

namespace App\Integrations\InsonInsurance\Enums;

# contract_status:
# 0 - new
# 12 - in monitoring (inspection) process
# 13 - monitoring (inspection) rejected
# 2 - policy genereted (SUCCESS case)
enum ContractStatus: int
{
    case NEW = 0;
    case PROCESSING = 12;
    case REJECTED = 13;
    case GENERATED = 2;
}
