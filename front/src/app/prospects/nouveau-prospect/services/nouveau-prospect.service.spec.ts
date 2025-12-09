import { TestBed } from '@angular/core/testing';

import { NouveauProspectService } from './nouveau-prospect.service';

describe('NouveauProspectService', () => {
  let service: NouveauProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(NouveauProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
