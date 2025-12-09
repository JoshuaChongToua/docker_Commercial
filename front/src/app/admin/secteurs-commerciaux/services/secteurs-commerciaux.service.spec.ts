import { TestBed } from '@angular/core/testing';

import { SecteursCommerciauxService } from './secteurs-commerciaux.service';

describe('SecteursCommerciauxService', () => {
  let service: SecteursCommerciauxService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(SecteursCommerciauxService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
