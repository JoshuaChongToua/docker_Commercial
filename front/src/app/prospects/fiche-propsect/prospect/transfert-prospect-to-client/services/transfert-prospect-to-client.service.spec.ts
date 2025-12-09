import { TestBed } from '@angular/core/testing';

import { TransfertProspectToClientService } from './transfert-prospect-to-client.service';

describe('TransfertProspectToClientService', () => {
  let service: TransfertProspectToClientService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(TransfertProspectToClientService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
