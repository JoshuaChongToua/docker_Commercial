import { TestBed } from '@angular/core/testing';

import { CreationAbonnementService } from './creation-abonnement.service';

describe('CreationAbonnementService', () => {
  let service: CreationAbonnementService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(CreationAbonnementService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
