import { TestBed } from '@angular/core/testing';

import { FacturesAttentePaiementsService } from './factures-attente-paiements.service';

describe('FacturesAttentePaiementsService', () => {
  let service: FacturesAttentePaiementsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(FacturesAttentePaiementsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
