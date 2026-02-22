<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class OrganizationData implements DataObject
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $regCertificate,
        public readonly ?string $regCertificateIssueDate,
        public readonly ?string $email,
        public readonly ?string $address,
        public readonly ?string $district,
        public readonly ?string $phone,
        public readonly ?string $oked,
        public readonly ?string $okedTitle,
        public readonly ?string $nameShort,
        public readonly ?string $representativeName,
        public readonly ?string $bankMfo,
        public readonly ?string $bankName,
        public readonly ?string $account,
        public readonly ?string $position,
        public readonly ?string $districtName,
        public readonly ?int $districtId,
        public readonly ?int $regionId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            regCertificate: $data['regCertificate'] ?? null,
            regCertificateIssueDate: $data['regCertificateIssueDate'] ?? null,
            email: $data['email'] ?? null,
            address: $data['address'] ?? null,
            district: $data['district'] ?? null,
            phone: $data['phone'] ?? null,
            oked: $data['oked'] ?? null,
            okedTitle: $data['okedTitle'] ?? null,
            nameShort: $data['nameShort'] ?? null,
            representativeName: $data['representativeName'] ?? null,
            bankMfo: $data['bankMfo'] ?? null,
            bankName: $data['bankName'] ?? null,
            account: $data['account'] ?? null,
            position: $data['position'] ?? null,
            districtName: $data['districtName'] ?? null,
            districtId: $data['districtId'] ?? null,
            regionId: $data['regionId'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'regCertificate' => $this->regCertificate,
            'regCertificateIssueDate' => $this->regCertificateIssueDate,
            'email' => $this->email,
            'address' => $this->address,
            'district' => $this->district,
            'phone' => $this->phone,
            'oked' => $this->oked,
            'okedTitle' => $this->okedTitle,
            'nameShort' => $this->nameShort,
            'representativeName' => $this->representativeName,
            'bankMfo' => $this->bankMfo,
            'bankName' => $this->bankName,
            'account' => $this->account,
            'position' => $this->position,
            'districtName' => $this->districtName,
            'districtId' => $this->districtId,
            'regionId' => $this->regionId,
        ];
    }
}
