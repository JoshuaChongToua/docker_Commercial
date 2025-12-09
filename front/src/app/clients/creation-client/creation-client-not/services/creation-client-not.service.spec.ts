import { TestBed } from '@angular/core/testing';

import { CreationClientNotService } from './creation-client-not.service';

describe('CreationClientNotService', () => {
  let service: CreationClientNotService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(CreationClientNotService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
