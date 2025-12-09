import { TestBed } from '@angular/core/testing';

import { SuppressionProspectService } from './suppression-prospect.service';

describe('SuppressionProspectService', () => {
  let service: SuppressionProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(SuppressionProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
